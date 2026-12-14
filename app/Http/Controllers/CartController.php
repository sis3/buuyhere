<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use App\Support\Money;
use Illuminate\Http\Request;

/**
 * Panier accessible sans compte : un invité est identifié par sa session,
 * un client connecté par son compte (voir CartService).
 */
class CartController extends Controller
{
    public function __construct(protected CartService $cart)
    {
    }

    public function index()
    {
        $cartItems = $this->cart->items();
        $subtotal = $cartItems->sum(fn ($item) => $item->price * $item->quantity);
        $totals = CartService::totals((float) $subtotal);

        return view('client.cart.index', [
            'cartItems' => $cartItems,
            'subtotal' => $totals['subtotal'],
            'totals' => $totals,
            'maxQty' => (int) config('shop.max_quantity_per_item', 10),
        ]);
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1|max:' . (int) config('shop.max_quantity_per_item', 10),
        ]);

        if ($product->is_coming_soon) {
            return $this->respond($request, false, "« {$product->name} » arrive bientôt : il n'est pas encore disponible à la commande.");
        }

        if (! $product->is_active || $product->quantity < 1) {
            return $this->respond($request, false, 'Ce produit est actuellement indisponible.');
        }

        $requested = (int) $request->input('quantity', 1);
        $inCart = $this->cart->add($product, $requested, $request->input('options'));

        if ($request->has('buy_now')) {
            return redirect()->route('checkout.index');
        }

        $message = $inCart < $requested
            ? "« {$product->name} » ajouté au panier (quantité limitée à {$inCart} selon le stock)."
            : "« {$product->name} » a été ajouté au panier.";

        return $this->respond($request, true, $message);
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $item = $this->cart->find($cartItem->id);

        if (! $item) {
            return response()->json(['success' => false, 'message' => 'Article introuvable dans votre panier.'], 404);
        }

        $request->validate(['quantity' => 'required|integer|min:1|max:' . (int) config('shop.max_quantity_per_item', 10)]);

        $item->load('product');
        $this->cart->setQuantity($item, (int) $request->quantity);
        $item->refresh();

        $subtotal = $this->cart->items()->sum(fn ($i) => $i->price * $i->quantity);
        $totals = CartService::totals((float) $subtotal);

        return response()->json([
            'success' => true,
            'quantity' => $item->quantity,
            'line_total' => Money::format($item->price * $item->quantity),
            'subtotal' => Money::format($totals['subtotal']),
            'shipping' => $totals['shipping_label'],
            'tax' => Money::format($totals['tax']),
            'total' => Money::format($totals['total']),
            'count' => $this->cart->count(),
        ]);
    }

    public function destroy(CartItem $cartItem)
    {
        $item = $this->cart->find($cartItem->id);

        if (! $item) {
            return redirect()->route('cart.index')->with('error', 'Article introuvable dans votre panier.');
        }

        $item->delete();

        return redirect()->route('cart.index')->with('success', 'Produit retiré du panier.');
    }

    public function clear()
    {
        $this->cart->clear();

        return redirect()->route('cart.index')->with('success', 'Panier vidé.');
    }

    private function respond(Request $request, bool $ok, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => $ok,
                'message' => $message,
                'count' => $this->cart->count(),
            ], $ok ? 200 : 422);
        }

        return redirect()->back()->with($ok ? 'success' : 'error', $message);
    }
}
