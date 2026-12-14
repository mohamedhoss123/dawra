<?php

namespace App\Enums;

enum GoalStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return __("ui.goal_statuses.{$this->value}");
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Active => 'dawra-badge-info',
            self::Completed => 'dawra-badge-success',
            self::Cancelled => 'dawra-badge-muted',
        };
    }
}
