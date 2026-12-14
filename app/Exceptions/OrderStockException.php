<?php

namespace App\Exceptions;

use RuntimeException;

/** Stock insuffisant ou produit introuvable lors de la création / modification d'une commande par l'admin. */
class OrderStockException extends RuntimeException
{
}
