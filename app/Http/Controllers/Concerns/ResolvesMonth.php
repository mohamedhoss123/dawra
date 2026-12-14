<?php

namespace App\Http\Controllers\Concerns;

use Carbon\CarbonImmutable;

trait ResolvesMonth
{
    /**
     * Turn a validated "Y-m" query value into the first day of that month.
     */
    protected function resolveMonth(?string $value): CarbonImmutable
    {
        if ($value === null || $value === '') {
            return CarbonImmutable::today()->startOfMonth();
        }

        $date = CarbonImmutable::createFromFormat('!Y-m', $value);

        return $date instanceof CarbonImmutable
            ? $date
            : CarbonImmutable::today()->startOfMonth();
    }
}
