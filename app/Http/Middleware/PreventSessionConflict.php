<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PreventSessionConflict
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Vérifier et gérer les conflits de session
        $currentPath = $request->path();

        // Si accès à l'admin et client connecté
        if (str_starts_with($currentPath, 'admin') && Auth::guard('customer')->check()) {
            Auth::guard('customer')->logout();
            Session::flush();
            Session::regenerate();

            return redirect()->route('admin.login')
                ->with('warning', 'Session client fermée pour accéder à l\'administration.');
        }

        // Si accès au client et admin connecté
        if (str_starts_with($currentPath, 'customer') && Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
            Session::flush();
            Session::regenerate();

            return redirect()->route('customer.login')
                ->with('warning', 'Session admin fermée pour accéder à l\'espace client.');
        }

        // 2. Régénérer le token CSRF sur les pages de login
        if ($request->is('admin/login') || $request->is('customer/login')) {
            Session::regenerateToken();
        }

        return $next($request);
    }
}
