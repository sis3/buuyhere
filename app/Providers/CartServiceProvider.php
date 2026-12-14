<?php

namespace App\Providers;

use App\Services\CartService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class CartServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Un seul panier (et un seul calcul du compteur) par requête
        $this->app->singleton(CartService::class);
    }

    public function boot(): void
    {
        // Compteur du panier pour l'en-tête (invité ou client connecté)
        View::composer('client.home.layouts.app', function ($view) {
            try {
                $view->with('cartCount', app(CartService::class)->count());
            } catch (\Throwable $e) {
                $view->with('cartCount', 0);
            }
        });
    }
}
