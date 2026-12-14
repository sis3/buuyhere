<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Product;
use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Panier unique pour les clients connectés (cart_items.customer_id)
 * et pour les invités (cart_items.session_id).
 */
class CartService
{
    public const SESSION_KEY = 'cart_session_id';

    protected ?int $countCache = null;

    /* ------------------------------------------------------------ */
    /* Propriétaire du panier                                        */
    /* ------------------------------------------------------------ */

    public function customerId(): ?int
    {
        return Auth::guard('customer')->id();
    }

    /** Identifiant de panier invité (créé au premier ajout si $create) */
    public function sessionId(bool $create = false): ?string
    {
        $id = session(self::SESSION_KEY);

        if (! $id && $create) {
            $id = (string) Str::uuid();
            session([self::SESSION_KEY => $id]);
        }

        return $id ?: null;
    }

    /** Requête limitée au panier de la personne courante */
    public function query(): Builder
    {
        $query = CartItem::query();

        if ($customerId = $this->customerId()) {
            return $query->where('customer_id', $customerId);
        }

        if ($sessionId = $this->sessionId()) {
            return $query->whereNull('customer_id')->where('session_id', $sessionId);
        }

        // Aucun panier : requête qui ne renvoie rien
        return $query->whereRaw('1 = 0');
    }

    /* ------------------------------------------------------------ */
    /* Lecture                                                       */
    /* ------------------------------------------------------------ */

    /** Lignes du panier avec leur produit (produits inactifs ignorés, prix synchronisés) */
    public function items(): Collection
    {
        $items = $this->query()->with('product')->get();

        return $items->filter(function (CartItem $item) {
            if (! $item->product || ! $item->product->is_active || $item->product->is_coming_soon) {
                $item->delete();

                return false;
            }

            if ((float) $item->price !== (float) $item->product->price) {
                $item->update(['price' => $item->product->price]);
            }

            return true;
        })->values();
    }

    public function count(): int
    {
        return $this->countCache ??= (int) $this->query()->sum('quantity');
    }

    public function find(int $id): ?CartItem
    {
        return $this->query()->whereKey($id)->first();
    }

    /* ------------------------------------------------------------ */
    /* Écriture                                                      */
    /* ------------------------------------------------------------ */

    public function maxQuantityFor(Product $product): int
    {
        return max(0, min((int) $product->quantity, (int) config('shop.max_quantity_per_item', 10)));
    }

    /**
     * Ajoute un produit. Retourne la quantité réellement présente dans le panier.
     */
    public function add(Product $product, int $quantity, ?array $options = null): int
    {
        $max = $this->maxQuantityFor($product);
        $quantity = max(1, $quantity);

        $attributes = $this->customerId()
            ? ['customer_id' => $this->customerId()]
            : ['customer_id' => null, 'session_id' => $this->sessionId(true)];

        $item = CartItem::where($attributes)->where('product_id', $product->id)->first();

        if ($item) {
            $item->update([
                'quantity' => min($item->quantity + $quantity, $max),
                'price' => $product->price,
            ]);
        } else {
            $item = CartItem::create($attributes + [
                'product_id' => $product->id,
                'quantity' => min($quantity, $max),
                'price' => $product->price,
                'options' => $options,
            ]);
        }

        $this->countCache = null;

        return $item->quantity;
    }

    public function setQuantity(CartItem $item, int $quantity): CartItem
    {
        $max = $item->product ? $this->maxQuantityFor($item->product) : (int) config('shop.max_quantity_per_item', 10);
        $item->update(['quantity' => max(1, min($quantity, max($max, 1)))]);
        $this->countCache = null;

        return $item;
    }

    public function clear(): void
    {
        $this->query()->delete();
        $this->countCache = null;
    }

    /**
     * À la connexion / inscription : le panier invité rejoint le panier du compte.
     */
    public function mergeGuestCartInto(Customer $customer): void
    {
        $sessionId = $this->sessionId();

        if (! $sessionId) {
            return;
        }

        $guestItems = CartItem::whereNull('customer_id')->where('session_id', $sessionId)->get();

        foreach ($guestItems as $guest) {
            $existing = CartItem::where('customer_id', $customer->id)
                ->where('product_id', $guest->product_id)
                ->first();

            if ($existing) {
                $max = $guest->product ? $this->maxQuantityFor($guest->product) : (int) config('shop.max_quantity_per_item', 10);
                $existing->update(['quantity' => min($existing->quantity + $guest->quantity, max($max, 1))]);
                $guest->delete();
            } else {
                $guest->update(['customer_id' => $customer->id, 'session_id' => null]);
            }
        }

        session()->forget(self::SESSION_KEY);
        $this->countCache = null;
    }

    /* ------------------------------------------------------------ */
    /* Totaux                                                        */
    /* ------------------------------------------------------------ */

    public static function totals(float $subtotal): array
    {
        $fee = (float) config('shop.shipping_fee', 0);
        $threshold = config('shop.free_shipping_threshold');
        $freeShipping = $threshold !== null && $subtotal >= (float) $threshold;

        $shipping = $freeShipping ? 0.0 : $fee;
        $taxRate = (float) config('shop.tax_rate', 0);
        $tax = round($subtotal * $taxRate);

        if ($freeShipping) {
            $shippingLabel = 'Offerte';
        } elseif ($fee > 0) {
            $shippingLabel = Money::format($fee);
        } else {
            $shippingLabel = 'À confirmer par téléphone';
        }

        return [
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'shipping_label' => $shippingLabel,
            'tax' => $tax,
            'tax_rate' => $taxRate,
            'total' => $subtotal + $shipping + $tax,
        ];
    }
}
