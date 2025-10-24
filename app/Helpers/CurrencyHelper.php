<?php

namespace App\Helpers;

use App\Models\Currency;

class CurrencyHelper
{
    /**
     * Format amount with default currency (RWF)
     */
    public static function format($amount, $currencyId = null)
    {
        if ($currencyId) {
            $currency = Currency::find($currencyId);
        } else {
            $currency = Currency::getDefault();
        }

        if (!$currency) {
            return 'RWF ' . number_format($amount, 0);
        }

        return $currency->format($amount);
    }

    /**
     * Get default currency (RWF)
     */
    public static function getDefault()
    {
        return Currency::getDefault();
    }

    /**
     * Get all active currencies
     */
    public static function getActive()
    {
        return Currency::getActive();
    }

    /**
     * Format amount specifically for RWF
     */
    public static function formatRWF($amount)
    {
        return 'RWF ' . number_format($amount, 0);
    }

    /**
     * Convert amount between currencies (placeholder for future use)
     */
    public static function convert($amount, $fromCurrencyId, $toCurrencyId)
    {
        $fromCurrency = Currency::find($fromCurrencyId);
        $toCurrency = Currency::find($toCurrencyId);

        if (!$fromCurrency || !$toCurrency) {
            return $amount;
        }

        // Convert to base currency first, then to target currency
        $baseAmount = $amount * $fromCurrency->exchange_rate;
        return $baseAmount / $toCurrency->exchange_rate;
    }
}