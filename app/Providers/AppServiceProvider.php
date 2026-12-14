<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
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
        // Utilisée par le menu AdminLTE (config/adminlte.php) : sans cette autorisation,
        // toute la section "Pages légales" était masquée pour tout le monde.
        Gate::define('manage-legal-pages', fn ($user) => method_exists($user, 'hasRole') && $user->hasRole('admin'));
    }
}
