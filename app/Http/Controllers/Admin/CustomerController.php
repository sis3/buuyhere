<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

/**
 * Clients ayant créé un compte sur le site (table customers).
 * Les commandes passées sans compte apparaissent seulement dans Commandes.
 */
class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $notCancelled = fn ($q) => $q->where('status', '!=', 'cancelled');

        $query = Customer::query()
            ->withCount(['orders as orders_count' => $notCancelled])
            ->withSum(['orders as total_spent' => $notCancelled], 'total_amount');

        if ($request->filled('q')) {
            $term = '%' . trim($request->q) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('city', 'like', $term);
            });
        }

        if ($request->boolean('with_orders')) {
            $query->whereHas('orders');
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => Customer::count(),
            'this_month' => Customer::where('created_at', '>=', now()->startOfMonth())->count(),
            'with_orders' => Customer::whereHas('orders')->count(),
        ];

        return view('admin.customers.index', compact('customers', 'stats'));
    }

    public function show(Customer $customer)
    {
        $orders = $customer->orders()->withCount('items')->latest()->get();
        $valid = $orders->where('status', '!=', 'cancelled');

        $summary = [
            'orders' => $valid->count(),
            'spent' => $valid->sum('total_amount'),
            'last_order' => $orders->first()?->created_at,
        ];

        return view('admin.customers.show', compact('customer', 'orders', 'summary'));
    }

    public function destroy(Customer $customer)
    {
        // Les commandes sont conservées (elles gardent le nom, le téléphone et l'adresse saisis)
        $ordersKept = $customer->orders()->count();
        $name = $customer->name;
        $customer->delete();

        return redirect()->route('admin.customers.index')->with(
            'success',
            "Le compte de {$name} a été supprimé" . ($ordersKept ? " ({$ordersKept} commande(s) conservée(s))." : '.')
        );
    }
}
