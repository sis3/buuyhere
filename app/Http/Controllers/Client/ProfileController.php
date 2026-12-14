<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CartItem;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;


class ProfileController extends Controller
{
    public function index()
    {
        $customer = Auth::guard('customer')->user();

        // 🛒 PANIER
        $cartItems = CartItem::with('product')
            ->where('customer_id', $customer->id)
            ->get();

        // 📦 COMMANDES
        $orders = Order::where('customer_id', $customer->id)
            ->with('items.product')
            ->latest()
            ->get();

        return view('client.profile.dashboard', [
            'customer' => $customer,
            'orders' => $orders,
            'cartItems' => $cartItems
        ]);
    }

    // 🔎 VOIR DÉTAIL COMMANDE
    public function showOrder(Order $order)
    {
        $this->authorizeOrder($order);

        $order->load('items.product');

        return view('client.profile.order_detail', compact('order'));
    }

    // 🔁 RECOMMANDER
    /* public function reorder(Order $order)
    {
        $this->authorizeOrder($order);

        foreach ($order->items as $item) {
            CartItem::updateOrCreate(
                [
                    'customer_id' => Auth::guard('customer')->id(),
                    'product_id' => $item->product_id
                ],
                [
                    'quantity' => \DB::raw("quantity + {$item->quantity}")
                ]
            );
        }

        return redirect()->route('cart.index')
            ->with('success', 'Commande ajoutée au panier');
    } */
    public function reorder(Order $order)
    {
        $this->authorizeOrder($order);

        $cart = app(CartService::class);
        $added = 0;

        foreach ($order->items()->with('product')->get() as $item) {
            $product = $item->product;

            if (! $product || ! $product->is_active || $product->quantity < 1) {
                continue; // produit retiré ou en rupture : on l'ignore
            }

            $cart->add($product, (int) $item->quantity);
            $added++;
        }

        if ($added === 0) {
            return back()->with('error', "Aucun produit de cette commande n'est disponible actuellement.");
        }

        return redirect()->route('cart.index')
            ->with('success', 'Les produits de la commande ont été ajoutés au panier.');
    }

    // ❌ ANNULER COMMANDE
    /* public function cancelOrder(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Seules les commandes en attente peuvent être annulées');
        }

        foreach ($order->items as $item) {
            $cartItem = CartItem::where('customer_id', Auth::guard('customer')->id())
                ->where('product_id', $item->product_id)
                ->first();

            if ($cartItem) {
                $cartItem->increment('quantity', $item->quantity);
            } else {
                CartItem::create([
                    'customer_id' => Auth::guard('customer')->id(),
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity
                ]);
            }
        }

        $order->status = 'cancelled';
        $order->save();

        return back()->with('success', 'Commande annulée et remise dans le panier');
    } */
    public function cancelOrder(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->status !== Order::STATUS_PENDING) {
            return back()->with('error', 'Seules les commandes en attente peuvent être annulées');
        }

        // Annule la commande et remet les produits en stock
        $order->cancel();

        return back()->with('success', 'Commande annulée.');
    }

    // 🗑️ SUPPRIMER COMMANDE
    public function deleteOrder(Order $order)
    {
        $this->authorizeOrder($order);

        // Seulement si commande annulée ou trop ancienne
        if (!in_array($order->status, ['cancelled', 'delivered', 'completed']) &&
            !$order->created_at->lt(now()->subMonth())) {
            return back()->with('error', 'Cette commande ne peut pas être supprimée');
        }

        $order->delete();

        return back()->with('success', 'Commande supprimée');
    }

    // 🛒 VIDER LE PANIER
    public function clearCart()
    {
        $customer = Auth::guard('customer')->user();

        CartItem::where('customer_id', $customer->id)->delete();

        return back()->with('success', 'Panier vidé avec succès');
    }

    // 🛒 RETIRER UN ARTICLE DU PANIER
    public function removeItem($id)
    {
        $cartItem = CartItem::findOrFail($id);

        // Vérifier que l'article appartient au client connecté
        if ($cartItem->customer_id !== Auth::guard('customer')->id()) {
            abort(403, 'Accès non autorisé');
        }

        $cartItem->delete();

        return back()->with('success', 'Article retiré du panier');
    }

    // 🔐 VÉRIFICATION D'AUTORISATION (utilise customer_id)
    private function authorizeOrder($order)
    {
        if ($order->customer_id !== Auth::guard('customer')->id()) {
            abort(403, 'Accès non autorisé');
        }
    }
}
