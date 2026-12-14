<?php

namespace App\Services;

use App\Models\User;

class DawraScore
{
    public function __construct(
        private readonly FinanceSummary $summary,
        private readonly StreakService $streak,
    ) {}

    /**
     * A 0-100 financial wellbeing score made of four weighted pillars.
     *
     * @param  array<string, mixed>  $snapshot
     * @return array<string, mixed>
     */
    public function for(User $user, array $snapshot): array
    {
        $budgets = $this->summary->budgetOverview($user);

        $budgetScore = $budgets->isEmpty()
            ? 50.0
            : ($budgets->filter(fn ($budget): bool => ! $budget->is_exceeded)->count() / $budgets->count()) * 100;

        $savingsRate = $snapshot['income'] > 0 ? $snapshot['saved'] / $snapshot['income'] : 0.0;
        $savingsScore = min(100.0, ($savingsRate / 0.20) * 100);

        $billsScore = 100.0 - min(100.0, $snapshot['bills_overdue_count'] * 25);

        if ($snapshot['bills_due_count'] === 0 && $snapshot['bills_overdue_count'] === 0) {
            $billsScore = 70.0;
        }

        $streakScore = min(100.0, ($this->streak->current($user) / 14) * 100);

        $score = (int) round(
            ($budgetScore * 0.40) + ($savingsScore * 0.30) + ($billsScore * 0.20) + ($streakScore * 0.10),
        );

        $grade = match (true) {
            $score >= 80 => 'excellent',
            $score >= 60 => 'good',
            $score >= 40 => 'fair',
            default => 'at_risk',
        };

        return [
            'score' => $score,
            'grade' => $grade,
            'grade_label' => __("ui.score.grades.{$grade}"),
            'parts' => [
                [
                    'key' => 'budgets',
                    'label' => __('ui.score.parts.budgets'),
                    'score' => (int) round($budgetScore),
                    'weight' => 40,
                    'icon' => 'bi-pie-chart',
                ],
                [
                    'key' => 'savings',
                    'label' => __('ui.score.parts.savings'),
                    'score' => (int) round($savingsScore),
                    'weight' => 30,
                    'icon' => 'bi-piggy-bank',
                ],
                [
                    'key' => 'bills',
                    'label' => __('ui.score.parts.bills'),
                    'score' => (int) round($billsScore),
                    'weight' => 20,
                    'icon' => 'bi-receipt',
                ],
                [
                    'key' => 'habit',
                    'label' => __('ui.score.parts.habit'),
                    'score' => (int) round($streakScore),
                    'weight' => 10,
                    'icon' => 'bi-fire',
                ],
            ],
        ];
    }
}
