<?php

namespace App\Http\Middleware;

use App\Models\CartItem;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SyncCartSession
{
    public function handle(Request $request, Closure $next)
    {
        // Si l'utilisateur n'est pas connecté
        if (!Auth::check()) {
            $sessionId = session('cart_session_id');

            // Si pas de session_id, vérifier s'il y a des cart_items anonymes
            if (!$sessionId) {
                $existingCart = CartItem::whereNull('user_id')->first();
                if ($existingCart && $existingCart->session_id) {
                    // Utiliser le session_id existant
                    session(['cart_session_id' => $existingCart->session_id]);
                } else {
                    // Créer un nouveau session_id
                    session(['cart_session_id' => \Illuminate\Support\Str::uuid()->toString()]);
                }
            }
        }

        return $next($request);
    }
}
