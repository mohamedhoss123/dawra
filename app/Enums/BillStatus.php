<?php

namespace App\Enums;

enum BillStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';

    public function label(): string
    {
        return __("ui.bill_statuses.{$this->value}");
    }

    public function badgeClass(): string
    {
        return $this === self::Paid ? 'dawra-badge-success' : 'dawra-badge-warning';
    }
}
