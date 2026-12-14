<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cash = 'cash';
    case Card = 'card';
    case Wallet = 'wallet';
    case Bank = 'bank';

    public function label(): string
    {
        return __("ui.payment_methods.{$this->value}");
    }

    public function icon(): string
    {
        return match ($this) {
            self::Cash => 'bi-cash-coin',
            self::Card => 'bi-credit-card',
            self::Wallet => 'bi-phone',
            self::Bank => 'bi-bank',
        };
    }
}
