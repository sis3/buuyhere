<?php

namespace App\Http\Middleware;

use App\Models\CartItem;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SyncCart
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && session()->has('cart_session_id')) {
            $sessionId = session('cart_session_id');

            // Transférer les items du panier de la session vers l'utilisateur
            CartItem::where('session_id', $sessionId)
                ->whereNull('user_id')
                ->update(['user_id' => Auth::id(), 'session_id' => null]);

            // Supprimer la session
            session()->forget('cart_session_id');
        }

        return $next($request);
    }
}
