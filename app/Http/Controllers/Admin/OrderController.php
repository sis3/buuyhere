<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\OrderStockException;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderManager;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /** Statuts que l'admin peut attribuer */
    private const STATUSES = ['pending', 'processing', 'completed', 'cancelled'];

    public function __construct(protected OrderManager $orders)
    {
    }

    public function index(Request $request)
    {
        $query = Order::with('customer')->withCount('items');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $term = '%' . trim($request->q) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('order_number', 'like', $term)
                    ->orWhere('customer_name', 'like', $term)
                    ->orWhere('customer_phone', 'like', $term)
                    ->orWhere('customer_email', 'like', $term);
            });
        }

        if ($request->query('type') === 'guest') {
            $query->whereNull('customer_id');
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        return view('admin.orders.create', [
            'order' => new Order(['status' => Order::STATUS_PENDING, 'payment_status' => Order::PAYMENT_STATUS_PENDING]),
            'products' => $this->productOptions(),
            'customers' => Customer::orderBy('name')->get(['id', 'name', 'email', 'phone', 'address', 'city']),
            'lines' => $this->oldLines([]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateOrder($request, creating: true);
        $lines = $request->input('items', []);

        try {
            $order = $this->orders->create($data, $lines);
        } catch (OrderStockException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', "Commande {$order->order_number} créée.");
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'items.product']);

        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load('items.product');

        return view('admin.orders.edit', [
            'order' => $order,
            'statuses' => self::STATUSES,
            'products' => $this->productOptions($order),
            'customers' => Customer::orderBy('name')->get(['id', 'name', 'email', 'phone', 'address', 'city']),
            'lines' => $this->oldLines($order->items->map(fn ($item) => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => (float) $item->price,
            ])->all()),
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $this->validateOrder($request, creating: false);
        $status = $data['status'];
        unset($data['status']);

        // Pas de modification des articles si la commande est (ou va être) annulée
        $lines = $request->has('items')
            && $order->status !== Order::STATUS_CANCELLED
            && $status !== Order::STATUS_CANCELLED
            ? $request->input('items', [])
            : null;

        if ($order->status === Order::STATUS_CANCELLED && $status !== Order::STATUS_CANCELLED) {
            return back()->withInput()->with('error', $this->reopenError());
        }

        try {
            $this->orders->update($order, array_filter($data, fn ($v) => $v !== null), $lines);
        } catch (OrderStockException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $this->applyStatus($order->refresh(), $status);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Commande mise à jour avec succès.');
    }

    public function destroy(Order $order)
    {
        // Une commande supprimée avant annulation remet ses produits en stock
        $order->cancel();
        $order->items()->delete();
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Commande supprimée avec succès.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:' . implode(',', self::STATUSES)]);

        if ($error = $this->applyStatus($order, $request->status)) {
            return back()->with('error', $error);
        }

        return back()->with('success', 'Statut de la commande mis à jour.');
    }

    /* ---------------------------------------------------------------- */

    private function validateOrder(Request $request, bool $creating): array
    {
        $statuses = $creating ? ['pending', 'processing', 'completed'] : self::STATUSES;

        return $request->validate([
            'status' => 'required|in:' . implode(',', $statuses),
            'payment_status' => 'nullable|in:pending,paid,failed,refunded',
            'payment_method' => 'nullable|in:cod,bank_transfer',
            'customer_id' => 'nullable|exists:customers,id',
            'customer_name' => ($creating ? 'required' : 'nullable') . '|string|max:120',
            'customer_phone' => ($creating ? 'required' : 'nullable') . '|string|max:40',
            'customer_email' => 'nullable|email|max:190',
            'delivery_city' => 'nullable|string|max:100',
            'delivery_address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:2000',
            'shipping_cost' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'items' => ($creating ? 'required' : 'sometimes') . '|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1|max:100000',
            'items.*.price' => 'nullable|numeric|min:0',
        ], [
            'customer_name.required' => 'Indiquez le nom du client.',
            'customer_phone.required' => 'Indiquez le téléphone du client.',
            'items.required' => 'Ajoutez au moins un produit à la commande.',
            'items.min' => 'Ajoutez au moins un produit à la commande.',
            'items.*.product_id.required' => 'Choisissez un produit sur chaque ligne.',
            'items.*.quantity.min' => 'La quantité doit être au moins 1.',
        ]);
    }

    /** Produits proposés dans le formulaire (+ ceux déjà présents dans la commande). */
    private function productOptions(?Order $order = null)
    {
        $inOrder = $order ? $order->items->pluck('product_id')->all() : [];

        return Product::query()
            ->where(fn ($q) => $q->where('is_active', true)->orWhereIn('id', $inOrder))
            ->orderBy('name')
            ->get(['id', 'name', 'price', 'quantity', 'sku']);
    }

    /** Lignes à réafficher : saisie précédente en cas d'erreur, sinon lignes par défaut. */
    private function oldLines(array $default): array
    {
        $lines = old('items', $default);

        return array_values(empty($lines) ? [['product_id' => null, 'quantity' => 1, 'price' => null]] : $lines);
    }

    private function reopenError(): string
    {
        return "Une commande annulée ne peut pas être rouverte : le stock a déjà été remis en vente. Faites-en passer une nouvelle.";
    }

    /**
     * Change le statut. Annuler remet le stock ; une commande annulée n'est pas rouverte
     * (le stock aurait déjà été restitué). Retourne un message d'erreur ou null.
     */
    private function applyStatus(Order $order, string $status): ?string
    {
        if ($status === $order->status) {
            return null;
        }

        if ($order->status === Order::STATUS_CANCELLED) {
            return $this->reopenError();
        }

        if ($status === Order::STATUS_CANCELLED) {
            $order->cancel();

            return null;
        }

        $order->update(['status' => $status]);

        return null;
    }
}
