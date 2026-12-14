<?php

namespace App\Enums;

use Carbon\CarbonImmutable;

enum Recurrence: string
{
    case None = 'none';
    case Weekly = 'weekly';
    case Monthly = 'monthly';
    case Yearly = 'yearly';

    public function label(): string
    {
        return __("ui.recurrences.{$this->value}");
    }

    public function nextDate(CarbonImmutable $date): ?CarbonImmutable
    {
        return match ($this) {
            self::None => null,
            self::Weekly => $date->addWeek(),
            self::Monthly => $date->addMonthNoOverflow(),
            self::Yearly => $date->addYearNoOverflow(),
        };
    }
}
