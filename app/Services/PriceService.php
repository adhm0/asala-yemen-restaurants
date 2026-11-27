<?php

namespace App\Services;

use Illuminate\Support\Number;

class PriceService
{
    public function __construct(
        private string $currency = 'SAR',
        private string $locale = 'ar',
    ) {}

    /**
     * Format a numeric price for display (e.g. "15 SAR" or "١٥ ر.س").
     *
     * Whole numbers drop trailing decimals; fractional amounts keep two.
     * The currency symbol is positioned by the active locale (RTL-aware).
     */
    public function format(float|int|string|null $amount): string
    {
        if ($amount === null) {
            return '';
        }

        $value = (float) $amount;
        $decimals = $value === floor($value) ? 0 : 2;
        $number = Number::format($value, precision: $decimals, maxPrecision: $decimals, locale: $this->locale);

        if ($this->locale === 'ar') {
            $currencyLabel = match ($this->currency) {
                'SAR' => 'ر.س',
                default => $this->currency,
            };

            return "{$number} {$currencyLabel}";
        }

        return "{$this->currency} {$number}";
    }
}
