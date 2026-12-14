<?php

namespace App\Services;

use App\Enums\GoalStatus;
use App\Models\User;
use Carbon\CarbonImmutable;

class StreakService
{
    /**
     * Count consecutive days with at least one logged transaction.
     * The streak may start today or yesterday so a day is not lost before it ends.
     */
    public function current(User $user): int
    {
        $dates = $user->transactions()
            ->select('transaction_date')
            ->distinct()
            ->orderByDesc('transaction_date')
            ->pluck('transaction_date')
            ->map(fn ($date): string => CarbonImmutable::parse($date)->toDateString())
            ->unique()
            ->values();

        if ($dates->isEmpty()) {
            return 0;
        }

        $cursor = CarbonImmutable::today();

        if (! $dates->contains($cursor->toDateString())) {
            $cursor = $cursor->subDay();
        }

        $streak = 0;

        while ($dates->contains($cursor->toDateString())) {
            $streak++;
            $cursor = $cursor->subDay();
        }

        return $streak;
    }

    /**
     * Number of active goals that have hit their target.
     */
    public function completedGoals(User $user): int
    {
        return $user->savingsGoals()
            ->where('status', GoalStatus::Completed)
            ->count();
    }
}
