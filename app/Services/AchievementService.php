<?php

namespace App\Services;

use App\Models\User;

class AchievementService
{
    public function __construct(
        private readonly FinanceSummary $summary,
        private readonly StreakService $streak,
    ) {}

    /**
     * Gamified badges computed from the user's real activity.
     *
     * @param  array<string, mixed>  $snapshot
     * @return array<string, mixed>
     */
    public function for(User $user, array $snapshot): array
    {
        $transactions = $user->transactions()->count();
        $streak = $this->streak->current($user);
        $budgets = $this->summary->budgetOverview($user);
        $completedGoals = $this->streak->completedGoals($user);
        $paidBills = $user->bills()->paid()->count();
        $overdueBills = $snapshot['bills_overdue_count'];

        $badges = [
            [
                'key' => 'first_step',
                'icon' => '🌱',
                'unlocked' => $transactions >= 1,
                'title' => __('ui.achievements.first_step.title'),
                'description' => __('ui.achievements.first_step.description'),
            ],
            [
                'key' => 'week_warrior',
                'icon' => '🔥',
                'unlocked' => $streak >= 7,
                'title' => __('ui.achievements.week_warrior.title'),
                'description' => __('ui.achievements.week_warrior.description'),
            ],
            [
                'key' => 'budget_boss',
                'icon' => '🛡️',
                'unlocked' => $budgets->count() >= 3 && $budgets->every(fn ($budget): bool => ! $budget->is_exceeded),
                'title' => __('ui.achievements.budget_boss.title'),
                'description' => __('ui.achievements.budget_boss.description'),
            ],
            [
                'key' => 'goal_getter',
                'icon' => '🎯',
                'unlocked' => $completedGoals >= 1,
                'title' => __('ui.achievements.goal_getter.title'),
                'description' => __('ui.achievements.goal_getter.description'),
            ],
            [
                'key' => 'bill_ninja',
                'icon' => '🧾',
                'unlocked' => $paidBills >= 3 && $overdueBills === 0,
                'title' => __('ui.achievements.bill_ninja.title'),
                'description' => __('ui.achievements.bill_ninja.description'),
            ],
            [
                'key' => 'super_saver',
                'icon' => '💎',
                'unlocked' => $snapshot['income'] > 0 && $snapshot['saved'] >= $snapshot['income'] * 0.10,
                'title' => __('ui.achievements.super_saver.title'),
                'description' => __('ui.achievements.super_saver.description'),
            ],
        ];

        return [
            'badges' => $badges,
            'unlocked' => collect($badges)->where('unlocked', true)->count(),
            'total' => count($badges),
        ];
    }
}
