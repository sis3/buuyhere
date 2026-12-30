<?php

namespace App\Observers;

use App\Models\Product;
use App\Services\StockAlertService;

/**
 * Surveille les produits : dès qu'un produit indisponible (stock à zéro, « arrive bientôt »
 * ou désactivé) redevient achetable, les personnes en attente sont prévenues.
 * Marche quel que soit l'endroit du changement : admin, annulation de commande, import…
 */
class ProductObserver
{
    public function __construct(private StockAlertService $alerts)
    {
    }

    public function updated(Product $product): void
    {
        if (! $product->wasChanged(['quantity', 'is_coming_soon', 'is_active'])) {
            return;
        }

        $wasAvailable = (bool) $product->getOriginal('is_active')
            && ! (bool) $product->getOriginal('is_coming_soon')
            && (int) $product->getOriginal('quantity') > 0;

        if (! $wasAvailable && $product->is_purchasable) {
            $this->alerts->productBecameAvailable($product);
        }
    }
}
