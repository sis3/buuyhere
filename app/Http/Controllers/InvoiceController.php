<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\Invoice;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /** Télécharge la facture PDF d'une commande. */
    public function download(Order $order)
    {
        abort_unless($this->canAccess($order), 403, 'Accès non autorisé à cette facture.');

        return Invoice::pdf($order)->download(Invoice::filename($order));
    }

    /** Affiche la facture dans le navigateur (aperçu / impression). */
    public function show(Order $order)
    {
        abort_unless($this->canAccess($order), 403, 'Accès non autorisé à cette facture.');

        return Invoice::pdf($order)->stream(Invoice::filename($order));
    }

    /**
     * Accès autorisé pour :
     *  - un administrateur connecté,
     *  - le client propriétaire de la commande,
     *  - le visiteur sans compte qui vient de passer la commande (même session).
     */
    private function canAccess(Order $order): bool
    {
        $admin = Auth::guard('web')->user();
        if ($admin && method_exists($admin, 'hasRole') && $admin->hasRole('admin')) {
            return true;
        }

        $customer = Auth::guard('customer')->user();
        if ($customer && $order->customer_id === $customer->id) {
            return true;
        }

        return in_array($order->id, (array) session('guest_orders', []), true);
    }
}
