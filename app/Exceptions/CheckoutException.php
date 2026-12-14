<?php

namespace App\Exceptions;

/** Erreur "métier" pendant la commande (stock, produit retiré...) : message affichable au client. */
class CheckoutException extends \RuntimeException
{
}
