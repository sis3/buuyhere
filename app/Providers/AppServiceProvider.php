<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockAlert;
use App\Observers\ProductObserver;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Dates en français partout (« il y a 2 heures », « 14 décembre »)
        \Illuminate\Support\Carbon::setLocale('fr');

        Gate::define('manage-legal-pages', fn ($user) => method_exists($user, 'hasRole') && $user->hasRole('admin'));

        // Prévient les clients en attente quand un produit redevient disponible
        Product::observe(ProductObserver::class);

        // Menu des catégories du site (mis en cache, voir Category::navigationTree)
        View::composer(['client.home.layouts.app', 'client.home.index'], function ($view) {
            $view->with('navCategories', $this->safely(fn () => Category::navigationTree(), collect()));
        });

        // Compteurs affichés dans le menu de l'administration
        View::composer('admin.layouts.app', function ($view) {
            $view->with('adminCounters', $this->safely(fn () => [
                'orders_pending' => Order::where('status', 'pending')->count(),
                'alerts_whatsapp' => Schema::hasTable('stock_alerts') ? StockAlert::whatsappToSend()->count() : 0,
            ], ['orders_pending' => 0, 'alerts_whatsapp' => 0]));
        });
    }

    /** Évite qu'une table manquante (migration pas encore lancée) casse tout le site. */
    private function safely(callable $callback, $fallback)
    {
        try {
            return $callback();
        } catch (\Throwable $e) {
            report($e);

            return $fallback;
        }
    }
}
