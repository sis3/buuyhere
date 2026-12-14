<?php

namespace App\Support;

class Money
{
    /** Ex : 25000 -> "25 000 FCFA" */
    public static function format($amount, bool $withCurrency = true): string
    {
        $formatted = number_format((float) $amount, 0, ',', "\u{00A0}");

        return $withCurrency ? $formatted . ' ' . config('shop.currency', 'FCFA') : $formatted;
    }
}
