<?php

use Carbon\CarbonInterface;

if (! function_exists('money')) {
    /**
     * Format an amount using the active locale's currency style.
     */
    function money(float|int|string|null $amount, bool $withCurrency = true): string
    {
        $value = (float) ($amount ?? 0);
        $decimals = abs($value - round($value)) > 0.001 ? 2 : 0;
        $formatted = number_format($value, $decimals);

        if (! $withCurrency) {
            return $formatted;
        }

        return app()->getLocale() === 'ar'
            ? $formatted.' ج.م'
            : 'EGP '.$formatted;
    }
}

if (! function_exists('percent')) {
    /**
     * Format a percentage value for display.
     */
    function percent(float|int|string|null $value, int $decimals = 0): string
    {
        return number_format((float) ($value ?? 0), $decimals).'%';
    }
}

if (! function_exists('month_label')) {
    /**
     * Localized month and year label.
     */
    function month_label(CarbonInterface $date): string
    {
        return $date->copy()->locale(app()->getLocale())->translatedFormat('F Y');
    }
}
