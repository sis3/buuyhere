<?php

namespace App\Support;

use App\Models\User;

class ShopMail
{
    /**
     * Adresse qui reçoit les commandes et messages du site :
     * SHOP_ORDER_EMAIL, sinon le premier compte administrateur.
     */
    public static function recipient(): ?string
    {
        if ($email = config('shop.order_notification_email')) {
            return $email;
        }

        try {
            $admin = User::role('admin')->orderBy('id')->first();
        } catch (\Throwable $e) {
            $admin = null;
        }

        return $admin?->email ?? User::query()->orderBy('id')->value('email');
    }
}
