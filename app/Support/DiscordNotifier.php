<?php

namespace App\Support;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Envoi de messages sur un salon Discord via un webhook.
 * URL lue dans DISCORD_WEBHOOK_URL (config shop.discord_webhook_url ou services.discord.webhook_url).
 */
class DiscordNotifier
{
    /**
     * Salon Discord partagé avec SODA : chaque message est marqué « buyhere »
     * (voir tag()) pour savoir de quel site il vient.
     * DISCORD_WEBHOOK_URL dans .env permet de changer de salon plus tard.
     */
    private const SHARED_WEBHOOK = "https://discord.com/api/webhooks/1561532521840246865/HTIwVJjKAclEStYG5tXSE34-p6aot1VKav0_c0TUkXUg1FIhnJvGp8rB8Lz22dtTyXC6";

    public static function webhookUrl(): ?string
    {
        $url = config('shop.discord_webhook_url') ?: config('services.discord.webhook_url') ?: self::SHARED_WEBHOOK;

        return $url ? trim($url, " \t\n\r\0\x0B\"'") : null;
    }

    /** Nom du site affiché dans Discord. */
    public static function siteName(): string
    {
        return (string) config('shop.name', 'buyhere') ?: 'buyhere';
    }

    /** Étiquette mise en tête de chaque message, pour le distinguer de SODA. */
    public static function siteTag(): string
    {
        return '🔷 **[' . mb_strtoupper(static::siteName()) . ']**';
    }

    /** Adresse publique du site, si elle est configurée (APP_URL). */
    public static function siteUrl(): ?string
    {
        $url = rtrim((string) config('app.url'), '/');

        return $url !== '' && ! str_contains($url, 'localhost') && ! str_contains($url, '127.0.0.1') ? $url : null;
    }

    /**
     * Marque le message avec le nom du site : nom de l'expéditeur, préfixe du texte
     * et pied des embeds. Appliqué à tous les envois (commandes, erreurs, tests).
     */
    public static function tag(array $payload): array
    {
        $site = static::siteName();

        $username = trim((string) ($payload['username'] ?? ''));
        if ($username === '') {
            $username = $site;
        } elseif (mb_stripos($username, $site) === false) {
            $username = $site . ' · ' . $username;
        }
        $payload['username'] = mb_substr($username, 0, 80);

        if (isset($payload['content']) && $payload['content'] !== '' && ! str_starts_with($payload['content'], static::siteTag())) {
            $payload['content'] = mb_strimwidth(static::siteTag() . ' ' . $payload['content'], 0, 2000, '…');
        }

        if (! empty($payload['embeds'])) {
            $footer = 'Site : ' . $site . (static::siteUrl() ? ' · ' . static::siteUrl() : '');
            foreach ($payload['embeds'] as &$embed) {
                $embed['footer'] = ['text' => $footer];
                $embed['author'] = $embed['author'] ?? ['name' => $site];
            }
            unset($embed);
        }

        return $payload;
    }

    /**
     * Envoie un message, avec des fichiers joints si besoin (ex. facture PDF).
     * Ne lève jamais d'exception.
     *
     * @param  array<string, string>  $files  nom du fichier => contenu
     * @return array{ok: bool, message: string}
     */
    public static function send(array $payload, array $files = []): array
    {
        $payload = static::tag($payload);

        $url = static::webhookUrl();

        if (! $url) {
            return static::fail("DISCORD_WEBHOOK_URL est vide : ajoutez-la dans .env puis lancez « php artisan config:clear ».");
        }

        if (! str_starts_with($url, 'https://discord.com/api/webhooks/') && ! str_starts_with($url, 'https://discordapp.com/api/webhooks/')) {
            return static::fail("DISCORD_WEBHOOK_URL n'est pas une URL de webhook (elle doit commencer par https://discord.com/api/webhooks/).");
        }

        try {
            if ($files) {
                // Envoi « multipart » : le message dans payload_json, les fichiers à côté
                $request = Http::timeout(30)->acceptJson();
                $i = 0;
                foreach ($files as $name => $contents) {
                    $request = $request->attach("files[{$i}]", $contents, $name);
                    $i++;
                }
                $response = $request->post($url, ['payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE)]);

                // Fichier refusé (trop lourd…) : on envoie au moins le texte
                if (! $response->successful()) {
                    static::fail('Pièce jointe refusée par Discord (HTTP ' . $response->status() . '), envoi du texte seul.');
                    $response = Http::timeout(10)->acceptJson()->post($url, $payload);
                }
            } else {
                $response = Http::timeout(10)->acceptJson()->post($url, $payload);
            }
        } catch (\Throwable $e) {
            return static::fail('Connexion à Discord impossible depuis le serveur : ' . $e->getMessage());
        }

        if ($response->successful()) {
            return ['ok' => true, 'message' => 'Message envoyé sur Discord (HTTP ' . $response->status() . ').'];
        }

        return static::fail('Discord a refusé le message (HTTP ' . $response->status() . ') : ' . mb_substr($response->body(), 0, 500));
    }

    /** Message « nouvelle commande » au format embed Discord. */
    public static function orderPayload(Order $order): array
    {
        $order->loadMissing('items');

        $lignes = $order->items->map(fn ($item) => sprintf(
            '• **%s** × %d — %s',
            $item->product_name,
            $item->quantity,
            Money::format($item->total)
        ))->implode("\n");

        $fields = [
            ['name' => '👤 Client', 'value' => $order->customer_name . ($order->customer_id ? '' : ' (invité)'), 'inline' => true],
            ['name' => '📞 Téléphone', 'value' => $order->customer_phone, 'inline' => true],
            ['name' => '✉️ Email', 'value' => $order->customer_email ?: '—', 'inline' => true],
            ['name' => '📍 Livraison', 'value' => trim($order->delivery_city . "\n" . $order->delivery_address)],
            ['name' => '🛒 Articles', 'value' => $lignes],
            ['name' => 'Sous-total', 'value' => Money::format($order->subtotal), 'inline' => true],
            ['name' => 'Livraison', 'value' => (float) $order->shipping_cost > 0 ? Money::format($order->shipping_cost) : 'À confirmer', 'inline' => true],
            ['name' => '💰 Total', 'value' => '**' . Money::format($order->total_amount) . '**', 'inline' => true],
            ['name' => 'Paiement', 'value' => 'Paiement à la livraison', 'inline' => true],
        ];

        if ($order->notes) {
            $fields[] = ['name' => '📝 Note du client', 'value' => $order->notes];
        }

        // Discord refuse les champs vides et ceux de plus de 1024 caractères
        $fields = array_map(function ($field) {
            $value = trim((string) $field['value']);
            $field['value'] = $value === '' ? '—' : mb_strimwidth($value, 0, 1024, '…');

            return $field;
        }, $fields);

        $embed = [
            'title' => '🛍️ Nouvelle commande ' . static::siteName() . ' ' . ($order->order_number ?: '#' . $order->id),
            'color' => 0x1B5778, // bleu buyhere
            'fields' => $fields,
            'timestamp' => ($order->created_at ?? now())->toIso8601String(),
        ];

        // Discord refuse les liens non publics (ex. http://localhost)
        try {
            $link = route('admin.orders.show', $order);
            if (str_starts_with($link, 'https://') && ! str_contains($link, 'localhost')) {
                $embed['url'] = $link;
            }
        } catch (\Throwable $e) {
            // pas de lien
        }

        return ['username' => static::siteName() . ' Commandes', 'embeds' => [$embed]];
    }

    private static function fail(string $message): array
    {
        // Canal "single" : on ne repasse pas par un éventuel logger Discord
        try {
            Log::channel('single')->error('[Discord ' . static::siteName() . '] ' . $message);
        } catch (\Throwable $e) {
            error_log('[Discord] ' . $message);
        }

        return ['ok' => false, 'message' => $message];
    }
}
