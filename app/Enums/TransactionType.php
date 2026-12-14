<?php

namespace App\Enums;

enum TransactionType: string
{
    case Income = 'income';
    case Expense = 'expense';

    public function label(): string
    {
        return __("ui.transaction_types.{$this->value}");
    }

    public function sign(): string
    {
        return $this === self::Income ? '+' : '−';
    }

    public function badgeClass(): string
    {
        return $this === self::Income ? 'dawra-badge-success' : 'dawra-badge-danger';
    }
}
