<?php // Open PHP tag.

namespace App\Services; // Group this helper under the Services namespace for autoloading.

class CurrencyFormatter // Service class responsible only for displaying money strings.
{
    public static function format(float|string $amount, string $currency = 'USD'): string // Static helper accepting numeric/string amount and ISO currency code.
    {
        $value = (float) $amount; // Normalize string/decimal input into a float for number_format.

        return match (strtoupper($currency)) { // Normalize currency casing (e.g., 'khr' -> 'KHR') and branch.
            'KHR' => number_format($value, 0, '.', ',') . ' ៛', // Format Cambodian Riel with 0 decimals and riel symbol.
            default => '$' . number_format($value, 2, '.', ','), // Format USD (and fallback) with 2 decimals and dollar sign.
        }; // End match expression.
    } // End format method.
} // End CurrencyFormatter class.