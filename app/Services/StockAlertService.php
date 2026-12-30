<?php

namespace App\Services;

use App\Mail\BackInStockMail;
use App\Models\Product;
use App\Models\StockAlert;
use App\Support\DiscordNotifier;
use App\Support\Money;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Alertes « Prévenez-moi quand c'est disponible ».
 *
 *  - Email : envoyé automatiquement dès que le produit redevient disponible.
 *  - WhatsApp : l'admin l'envoie en un clic depuis « Alertes » (message déjà rempli).
 */
class StockAlertService
{
    /**
     * Enregistre une demande. Si la même personne attend déjà ce produit, on met sa demande à jour
     * au lieu d'en créer une deuxième.
     */
    public function subscribe(Product $product, array $data): StockAlert
    {
        $email = isset($data['email']) ? mb_strtolower(trim($data['email'])) : null;
        $phone = isset($data['phone']) ? static::normalizePhone($data['phone']) : null;

        $existing = StockAlert::query()
            ->where('product_id', $product->id)
            ->pending()
            ->where(function ($q) use ($email, $phone) {
                if ($email) {
                    $q->orWhere('email', $email);
                }
                if ($phone) {
                    $q->orWhere('phone', $phone);
                }
            })
            ->first();

        $attributes = [
            'name' => $data['name'] ?? null,
            'email' => $email ?: null,
            'phone' => $phone ?: null,
            'channel' => $data['channel'],
            'customer_id' => $data['customer_id'] ?? null,
            'ip' => $data['ip'] ?? null,
        ];

        if ($existing) {
            $existing->fill(array_filter($attributes, fn ($v) => $v !== null))->save();

            return $existing;
        }

        return StockAlert::create($attributes + ['product_id' => $product->id]);
    }

    /**
     * Le produit vient de redevenir disponible : envoie les emails en attente
     * (après la réponse HTTP, pour ne pas ralentir l'admin) et prévient l'équipe sur Discord.
     */
    public function productBecameAvailable(Product $product): void
    {
        if (! StockAlert::where('product_id', $product->id)->pending()->exists()) {
            return;
        }

        $productId = $product->id;
        app()->terminating(function () use ($productId) {
            $product = Product::find($productId);
            if ($product && $product->is_purchasable) {
                $this->sendEmails($product);
            }
        });
    }

    /**
     * Envoie tous les emails encore dus pour ce produit.
     *
     * @return array{emails: int, failed: int, whatsapp: int}
     */
    public function sendEmails(Product $product): array
    {
        $sent = 0;
        $failed = 0;

        StockAlert::where('product_id', $product->id)->pending()->get()
            ->filter(fn (StockAlert $alert) => $alert->emailDue())
            ->each(function (StockAlert $alert) use ($product, &$sent, &$failed) {
                if ($this->sendEmail($alert, $product)) {
                    $sent++;
                } else {
                    $failed++;
                }
            });

        $whatsapp = StockAlert::where('product_id', $product->id)->whatsappToSend()->count();

        if ($sent || $whatsapp) {
            $this->notifyTeam($product, $sent, $whatsapp);
        }

        return ['emails' => $sent, 'failed' => $failed, 'whatsapp' => $whatsapp];
    }

    public function sendEmail(StockAlert $alert, ?Product $product = null): bool
    {
        $product ??= $alert->product;

        try {
            Mail::to($alert->email)->send(new BackInStockMail($alert, $product));
            $alert->email_sent_at = now();
            $alert->refreshStatus();

            return true;
        } catch (\Throwable $e) {
            Log::error("Alerte disponibilité #{$alert->id} : email non envoyé à {$alert->email} : " . $e->getMessage());

            return false;
        }
    }

    /** Lien wa.me avec le message prêt à envoyer (nom du produit, prix et lien). */
    public function whatsappUrl(StockAlert $alert): string
    {
        $product = $alert->product;
        $hello = $alert->name ? 'Bonjour ' . $alert->name . ',' : 'Bonjour,';
        $message = $product->is_purchasable
            ? "{$hello}\n\nBonne nouvelle : « {$product->name} » est de nouveau disponible sur " . config('shop.name', 'buyhere') . ' à ' . Money::format($product->price) . ".\n\nCommandez-le ici : " . route('products.show', $product->slug) . "\n\nPaiement à la livraison."
            : "{$hello}\n\nVous nous avez demandé de vous prévenir pour « {$product->name} ». Le voici : " . route('products.show', $product->slug);

        return 'https://wa.me/' . static::normalizePhone($alert->phone) . '?text=' . rawurlencode($message);
    }

    public function markWhatsappSent(StockAlert $alert): void
    {
        $alert->whatsapp_sent_at = now();
        $alert->refreshStatus();
    }

    /**
     * Numéro au format international sans « + » ni espaces (ce qu'attend wa.me).
     * Un numéro local (ex : 07 89 46 17 30) reçoit l'indicatif du pays de la boutique.
     */
    public static function normalizePhone(?string $phone): ?string
    {
        if (! $phone) {
            return null;
        }
        $trimmed = trim($phone);
        $digits = preg_replace('/\D+/', '', $trimmed);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($trimmed, '+')) {
            return $digits;
        }
        if (str_starts_with($digits, '00')) {
            return substr($digits, 2);
        }
        $code = (string) config('shop.country_code', '225');
        if (str_starts_with($digits, $code) && strlen($digits) > 10) {
            return $digits;
        }

        return $code . $digits;
    }

    private function notifyTeam(Product $product, int $emails, int $whatsapp): void
    {
        $lines = ["🔔 **« {$product->name} » est de nouveau disponible**"];
        if ($emails) {
            $lines[] = "✉️ {$emails} client(s) prévenu(s) par email automatiquement";
        }
        if ($whatsapp) {
            $lines[] = "💬 {$whatsapp} client(s) à prévenir sur WhatsApp : " . route('admin.stock-alerts.index', ['filter' => 'whatsapp']);
        }

        DiscordNotifier::send(['username' => config('shop.name', 'buyhere') . ' Alertes', 'content' => implode("\n", $lines)]);
    }
}
