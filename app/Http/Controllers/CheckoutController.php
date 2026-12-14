<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Mail\NewOrderNotification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CartService;
use App\Support\Money;
use App\Support\ShopMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Commande avec ou sans compte : le client renseigne son nom, son téléphone
 * et son adresse ; la boutique reçoit la commande (admin + email).
 */
class CheckoutController extends Controller
{
    public function __construct(protected CartService $cart)
    {
    }

    public function index()
    {
        $cartItems = $this->cart->items();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $subtotal = (float) $cartItems->sum(fn ($item) => $item->quantity * $item->price);

        return view('client.checkout.index', [
            'cartItems' => $cartItems,
            'totals' => CartService::totals($subtotal),
            'customer' => Auth::guard('customer')->user(),
        ]);
    }

    public function process(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|min:2|max:120',
            'customer_phone' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9][0-9\s().\-]{6,}$/'],
            'customer_email' => 'nullable|email|max:190',
            'delivery_city' => 'required|string|max:100',
            'delivery_address' => 'required|string|min:5|max:500',
            'notes' => 'nullable|string|max:500',
            'website' => 'nullable|max:0', // champ piège anti-robots : doit rester vide
        ], [
            'customer_name.required' => 'Veuillez indiquer votre nom.',
            'customer_phone.required' => 'Veuillez indiquer un numéro de téléphone pour la livraison.',
            'customer_phone.regex' => 'Le numéro de téléphone semble invalide.',
            'customer_email.email' => "L'adresse email n'est pas valide.",
            'delivery_city.required' => 'Veuillez indiquer votre ville ou commune.',
            'delivery_address.required' => 'Veuillez indiquer votre adresse de livraison.',
            'delivery_address.min' => "L'adresse de livraison est trop courte.",
        ]);

        $cartItems = $this->cart->items();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $customer = Auth::guard('customer')->user();

        try {
            $order = DB::transaction(function () use ($cartItems, $data, $customer) {
                $lines = [];
                $subtotal = 0;

                // Vérification du stock sur les données les plus récentes
                foreach ($cartItems as $item) {
                    $product = Product::lockForUpdate()->find($item->product_id);

                    if (! $product || ! $product->is_active || $product->is_coming_soon) {
                        throw new CheckoutException("« {$item->product->name} » n'est plus disponible.");
                    }

                    if ($product->quantity < $item->quantity) {
                        throw new CheckoutException(
                            $product->quantity > 0
                                ? "Stock insuffisant pour « {$product->name} » : il en reste {$product->quantity}."
                                : "« {$product->name} » est en rupture de stock."
                        );
                    }

                    $lines[] = [$product, (int) $item->quantity];
                    $subtotal += $product->price * $item->quantity;
                }

                $totals = CartService::totals((float) $subtotal);

                $order = Order::create([
                    'customer_id' => $customer?->id,
                    'customer_name' => $data['customer_name'],
                    'customer_email' => $data['customer_email'] ?? null,
                    'customer_phone' => $data['customer_phone'],
                    'delivery_city' => $data['delivery_city'],
                    'delivery_address' => $data['delivery_address'],
                    'notes' => $data['notes'] ?? null,
                    'status' => Order::STATUS_PENDING,
                    'payment_method' => 'cod',
                    'payment_status' => Order::PAYMENT_STATUS_PENDING,
                    'shipping_method' => 'standard',
                    'subtotal' => $totals['subtotal'],
                    'tax_amount' => $totals['tax'],
                    'shipping_cost' => $totals['shipping'],
                    'total_amount' => $totals['total'],
                ]);

                foreach ($lines as [$product, $quantity]) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'quantity' => $quantity,
                        'price' => $product->price,
                        'total' => $quantity * $product->price,
                    ]);

                    $product->decrement('quantity', $quantity);
                }

                $this->cart->clear();

                return $order;
            });
        } catch (CheckoutException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Erreur checkout : ' . $e->getMessage(), ['exception' => $e]);

            return back()->withInput()
                ->with('error', "Une erreur est survenue lors de l'enregistrement de votre commande. Veuillez réessayer.");
        }

        // Le visiteur sans compte peut consulter sa confirmation pendant sa session
        session()->push('guest_orders', $order->id);

        // Préremplir le profil d'un client connecté pour ses prochaines commandes
        if ($customer) {
            $customer->fill(array_filter([
                'phone' => $customer->phone ?: $data['customer_phone'],
                'address' => $customer->address ?: $data['delivery_address'],
                'city' => $customer->city ?: $data['delivery_city'],
            ]))->save();
        }

        $this->notifyShop($order);
        $this->notifyDiscord($order);

        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order)
    {
        $customer = Auth::guard('customer')->user();

        $isOwner = $customer && $order->customer_id === $customer->id;
        $isGuestOrderOfSession = in_array($order->id, (array) session('guest_orders', []), true);

        if (! $isOwner && ! $isGuestOrderOfSession) {
            return redirect()->route('home');
        }

        $order->load('items.product');

        return view('client.checkout.success', [
            'order' => $order,
            'customer' => $customer,
        ]);
    }

    public function cancel()
    {
        return view('client.checkout.cancel');
    }

    /** Prévient la boutique par email. Un échec d'envoi ne doit jamais faire échouer la commande. */
    private function notifyShop(Order $order): void
    {
        try {
            if ($to = ShopMail::recipient()) {
                Mail::to($to)->send(new NewOrderNotification($order));
            }
        } catch (\Throwable $e) {
            Log::error("Notification de la commande {$order->order_number} impossible : " . $e->getMessage());
        }
    }

    /**
     * Envoie la commande sur Discord : coordonnées du client, articles commandés et montant.
     * Un échec ne doit jamais faire échouer la commande.
     */
    private function notifyDiscord(Order $order): void
    {
        try {
            $order->loadMissing('items');

            // Articles commandés
            $articles = $order->items->map(fn ($item) => sprintf(
                '• %s × %d = %s',
                $item->product_name,
                $item->quantity,
                Money::format($item->total)
            ))->implode("\n");

            $livraison = (float) $order->shipping_cost > 0
                ? Money::format($order->shipping_cost)
                : 'À confirmer';

            $message = implode("\n", array_filter([
                "🛍️ **NOUVELLE COMMANDE {$order->order_number}**",
                \App\Support\DiscordNotifier::siteUrl() ? '🌐 Site : ' . \App\Support\DiscordNotifier::siteUrl() : null,
                '',
                '👤 **Client**',
                'Nom : ' . $order->customer_name . ($order->customer_id ? '' : ' (sans compte)'),
                'Téléphone : ' . $order->customer_phone,
                'Email : ' . ($order->customer_email ?: '—'),
                'Ville : ' . $order->delivery_city,
                'Adresse : ' . $order->delivery_address,
                $order->notes ? 'Note : ' . $order->notes : null,
                '',
                '🛒 **Articles commandés**',
                $articles ?: '—',
                '',
                '💰 **Montant**',
                'Sous-total : ' . Money::format($order->subtotal),
                'Livraison : ' . $livraison,
                '**TOTAL : ' . Money::format($order->total_amount) . '**',
                'Paiement : à la livraison',
            ], fn ($ligne) => $ligne !== null));

            // Facture PDF jointe au message (si le package dompdf est installé)
            $files = [];
            if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
                try {
                    $files[\App\Support\Invoice::filename($order)] = \App\Support\Invoice::output($order);
                } catch (\Throwable $e) {
                    Log::channel('single')->error("Facture PDF de la commande {$order->order_number} impossible : " . $e->getMessage());
                }
            }

            // Discord limite un message à 2000 caractères
            \App\Support\DiscordNotifier::send([
                'username' => \App\Support\DiscordNotifier::siteName() . ' Commandes',
                'content' => mb_strimwidth($message, 0, 1990, '…'),
            ], $files);
        } catch (\Throwable $e) {
            Log::channel('single')->error("Notification Discord de la commande {$order->order_number} impossible : " . $e->getMessage());
        }
    }
}
