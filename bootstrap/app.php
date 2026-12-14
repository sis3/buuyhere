<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'sync.cart' => \App\Http\Middleware\SyncCart::class,
            'sync.cart.session' => \App\Http\Middleware\SyncCartSession::class,
            //'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            //'auth.customer' => \App\Http\Middleware\AuthenticateCustomer::class,
        ]);

        // Visiteur non connecté : espace admin -> login admin, sinon -> login client
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('admin', 'admin/*', 'dashboard')
            ? route('login')
            : route('customer.login'));

        // Utilisateur déjà connecté qui ouvre une page "invité" (ex : /customer/login)
        $middleware->redirectUsersTo(fn (Request $request) => $request->is('customer/*')
            ? route('home')
            : route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
