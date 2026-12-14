<?php

namespace App\Console\Commands;

use App\Models\CartItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Session;

class FixCartSessions extends Command
{
    protected $signature = 'cart:fix-sessions';
    protected $description = 'Fix cart sessions mismatches';

    public function handle()
    {
        // Récupérer tous les cart_items sans user_id
        $cartItems = CartItem::whereNull('user_id')->get();

        $this->info('Found ' . $cartItems->count() . ' anonymous cart items');

        if ($cartItems->count() > 0) {
            $sessionId = $cartItems->first()->session_id;
            $this->info('Using session_id: ' . $sessionId);

            // Mettre à jour la session
            Session::put('cart_session_id', $sessionId);

            $this->info('Session fixed! Your cart should now show ' . $cartItems->count() . ' items.');
        } else {
            $this->info('No anonymous cart items found.');
        }

        return 0;
    }
}
