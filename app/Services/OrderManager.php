<?php

namespace App\Services;

use App\Exceptions\OrderStockException;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

/**
 * Création et modification des commandes depuis l'administration.
 *
 * Le stock suit toujours les articles de la commande :
 *  - un article ajouté ou une quantité augmentée retire du stock (refusé si le stock ne suffit pas) ;
 *  - un article retiré ou une quantité diminuée remet le stock en vente ;
 *  - une commande annulée a déjà rendu son stock : ses articles ne sont plus modifiables.
 */
class OrderManager
{
    /**
     * @param  array  $data   Coordonnées, statuts, frais (champs de la table orders)
     * @param  array  $lines  [['product_id' => 1, 'quantity' => 2, 'price' => 1500|null], ...]
     */
    public function create(array $data, array $lines): Order
    {
        $lines = $this->normalize($lines);

        if (empty($lines)) {
            throw new OrderStockException('Ajoutez au moins un produit à la commande.');
        }

        return DB::transaction(function () use ($data, $lines) {
            $order = Order::create($data + [
                'status' => Order::STATUS_PENDING,
                'payment_method' => 'cod',
                'payment_status' => Order::PAYMENT_STATUS_PENDING,
                'shipping_method' => 'standard',
                'total_amount' => 0,
                'subtotal' => 0,
            ]);

            $this->syncItems($order, $lines);
            $this->recalculate($order);

            return $order->fresh(['items']);
        });
    }

    /**
     * @param  array|null  $lines  null = articles inchangés
     */
    public function update(Order $order, array $data, ?array $lines = null): Order
    {
        return DB::transaction(function () use ($order, $data, $lines) {
            if ($lines !== null) {
                if ($order->status === Order::STATUS_CANCELLED) {
                    throw new OrderStockException("Une commande annulée ne peut plus être modifiée : son stock a déjà été remis en vente.");
                }

                $lines = $this->normalize($lines);

                if (empty($lines)) {
                    throw new OrderStockException('Une commande doit contenir au moins un produit. Pour la retirer, annulez-la ou supprimez-la.');
                }

                $this->syncItems($order, $lines);
            }

            $order->fill($data);
            $amountsChanged = $order->isDirty(['shipping_cost', 'discount_amount']);
            $order->save();

            // Les totaux ne sont recalculés que si les articles ou les frais changent
            if ($lines !== null || $amountsChanged) {
                $this->recalculate($order);
            }

            return $order->fresh(['items']);
        });
    }

    /** Fusionne les doublons (même produit sur deux lignes) et ignore les lignes vides. */
    private function normalize(array $lines): array
    {
        $merged = [];

        foreach ($lines as $line) {
            $productId = (int) ($line['product_id'] ?? 0);
            $quantity = (int) ($line['quantity'] ?? 0);

            if ($productId <= 0 || $quantity <= 0) {
                continue;
            }

            $price = isset($line['price']) && $line['price'] !== '' ? (float) $line['price'] : null;

            if (isset($merged[$productId])) {
                $merged[$productId]['quantity'] += $quantity;
            } else {
                $merged[$productId] = ['product_id' => $productId, 'quantity' => $quantity, 'price' => $price];
            }
        }

        return $merged;
    }

    /** Ajuste les articles et le stock produit par produit (différence entre l'ancien et le nouveau). */
    private function syncItems(Order $order, array $lines): void
    {
        $existing = $order->items()->get()->keyBy('product_id');
        $productIds = collect(array_keys($lines))->merge($existing->keys())->unique()->sort()->values();

        // Verrou des produits concernés (ordre stable pour éviter les interblocages)
        $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

        foreach ($productIds as $productId) {
            $old = (int) ($existing[$productId]->quantity ?? 0);
            $new = (int) ($lines[$productId]['quantity'] ?? 0);
            $delta = $new - $old;
            $product = $products[$productId] ?? null;

            if ($delta > 0) {
                if (! $product) {
                    throw new OrderStockException("Le produit #{$productId} n'existe plus.");
                }

                if ($product->quantity < $delta) {
                    $available = $product->quantity + $old;
                    throw new OrderStockException(
                        $available > 0
                            ? "Stock insuffisant pour « {$product->name} » : {$available} disponible(s) au maximum pour cette commande."
                            : "« {$product->name} » est en rupture de stock."
                    );
                }

                $product->decrement('quantity', $delta);
            } elseif ($delta < 0 && $product) {
                $product->increment('quantity', -$delta);
            }

            $item = $existing[$productId] ?? null;

            if ($new === 0) {
                $item?->delete();
                continue;
            }

            $price = $lines[$productId]['price'] ?? ($item ? (float) $item->price : (float) $product->price);

            if ($item) {
                $item->update(['quantity' => $new, 'price' => $price, 'total' => $new * $price]);
            } else {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'product_name' => $product->name,
                    'quantity' => $new,
                    'price' => $price,
                    'total' => $new * $price,
                ]);
            }
        }
    }

    /** Sous-total, taxe et total à partir des articles, des frais de livraison et de la remise. */
    private function recalculate(Order $order): void
    {
        $subtotal = (float) $order->items()->sum('total');
        $tax = round($subtotal * (float) config('shop.tax_rate', 0));
        $total = $subtotal + $tax + (float) ($order->shipping_cost ?? 0) - (float) ($order->discount_amount ?? 0);

        $order->forceFill([
            'subtotal' => $subtotal,
            'tax_amount' => $tax,
            'total_amount' => max(0, $total),
        ])->save();
    }
}
