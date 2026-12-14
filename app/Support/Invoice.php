<?php

namespace App\Support;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Facture PDF d'une commande (package barryvdh/laravel-dompdf).
 */
class Invoice
{
    /** Numéro de facture dérivé du numéro de commande : ORD-20261020-AB12CD → FAC-20261020-AB12CD */
    public static function number(Order $order): string
    {
        return preg_replace('/^ORD-/', 'FAC-', (string) $order->order_number) ?: 'FAC-' . $order->id;
    }

    public static function filename(Order $order): string
    {
        return 'facture-' . static::number($order) . '.pdf';
    }

    /** Contenu binaire du PDF */
    public static function output(Order $order): string
    {
        return static::pdf($order)->output();
    }

    public static function pdf(Order $order)
    {
        $order->loadMissing('items');

        return Pdf::loadView('invoices.order', [
            'order' => $order,
            'invoiceNumber' => static::number($order),
            'shop' => config('shop'),
            'logo' => static::logoDataUri(),
        ])->setPaper('a4');
    }

    /**
     * Logo intégré directement dans le PDF (data URI) : pas de chargement réseau,
     * fonctionne aussi en local. Retourne null si le fichier est introuvable.
     */
    public static function logoDataUri(): ?string
    {
        $path = public_path((string) config('shop.logo'));

        if (! config('shop.logo') || ! is_file($path)) {
            return null;
        }

        $mime = mime_content_type($path) ?: 'image/png';

        // dompdf a besoin de l'extension GD pour les images PNG / JPEG
        if (! extension_loaded('gd') && $mime !== 'image/svg+xml') {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    }
}
