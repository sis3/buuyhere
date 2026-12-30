<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockAlert;

/** Tableau de bord de l'administration buyhere. */
class DashboardController extends Controller
{
    public function __invoke()
    {
        $monthStart = now()->startOfMonth();
        $countedStatuses = ['processing', 'shipped', 'delivered', 'completed'];

        $monthOrders = Order::where('created_at', '>=', $monthStart)->where('status', '!=', 'cancelled');

        return view('dashboard', [
            'stats' => [
                'revenue_month' => (clone $monthOrders)->whereIn('status', $countedStatuses)->sum('total_amount'),
                'orders_month' => (clone $monthOrders)->count(),
                'orders_pending' => Order::where('status', 'pending')->count(),
                'products_active' => Product::where('is_active', true)->count(),
                'out_of_stock' => Product::where('is_active', true)->where('is_coming_soon', false)->where('quantity', '<=', 0)->count(),
                'coming_soon' => Product::where('is_active', true)->where('is_coming_soon', true)->count(),
                'customers' => Customer::count(),
                'categories' => Category::count(),
                'alerts_pending' => StockAlert::pending()->count(),
                'alerts_whatsapp' => StockAlert::whatsappToSend()->count(),
            ],
            'latestOrders' => Order::latest()->take(6)->get(),
            'lowStock' => Product::where('is_active', true)->where('is_coming_soon', false)
                ->where('quantity', '<=', 5)->orderBy('quantity')->take(6)->get(),
            'mostWanted' => Product::whereHas('pendingStockAlerts')->withCount('pendingStockAlerts')
                ->orderByDesc('pending_stock_alerts_count')->take(5)->get(),
        ]);
    }
}
