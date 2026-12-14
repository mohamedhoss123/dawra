<?php

namespace App\Services;

use App\Models\User;
use Carbon\CarbonImmutable;

class InsightService
{
    public function __construct(
        private readonly FinanceSummary $summary,
        private readonly StreakService $streak,
    ) {}

    /**
     * Rule-based, human-readable tips for the dashboard and insights page.
     *
     * @param  array<string, mixed>  $snapshot
     * @return array<int, array<string, string>>
     */
    public function for(User $user, array $snapshot): array
    {
        $insights = [];

        $breakdown = $this->summary->categoryBreakdown($user);

        if ($breakdown->isNotEmpty()) {
            $top = $breakdown->first();

            $insights[] = [
                'icon' => 'bi-pie-chart',
                'tone' => 'info',
                'title' => __('ui.insights.top_category_title'),
                'body' => __('ui.insights.top_category_body', [
                    'category' => $top['name'],
                    'percent' => percent($top['percentage'], 1),
                    'amount' => money($top['amount']),
                ]),
            ];
        }

        $budgets = $this->summary->budgetOverview($user);

        if ($budgets->isNotEmpty()) {
            $over = $budgets->filter(fn ($budget): bool => $budget->is_exceeded)->count();
            $near = $budgets->filter(fn ($budget): bool => ! $budget->is_exceeded && $budget->progress >= 80)->count();

            if ($over > 0) {
                $insights[] = [
                    'icon' => 'bi-exclamation-octagon',
                    'tone' => 'danger',
                    'title' => __('ui.insights.budget_over_title', ['count' => $over]),
                    'body' => __('ui.insights.budget_over_body', ['count' => $over]),
                ];
            } elseif ($near > 0) {
                $insights[] = [
                    'icon' => 'bi-exclamation-triangle',
                    'tone' => 'warning',
                    'title' => __('ui.insights.budget_near_title'),
                    'body' => __('ui.insights.budget_near_body', ['count' => $near]),
                ];
            } else {
                $insights[] = [
                    'icon' => 'bi-shield-check',
                    'tone' => 'success',
                    'title' => __('ui.insights.budget_ok_title'),
                    'body' => __('ui.insights.budget_ok_body', ['count' => $budgets->count()]),
                ];
            }
        }

        $lastMonth = $this->summary->snapshot($user, CarbonImmutable::now()->subMonthNoOverflow());

        if ($lastMonth['spent'] > 0 && $snapshot['spent'] > 0) {
            $change = (($snapshot['spent'] - $lastMonth['spent']) / $lastMonth['spent']) * 100;

            if ($change >= 10) {
                $insights[] = [
                    'icon' => 'bi-graph-up-arrow',
                    'tone' => 'warning',
                    'title' => __('ui.insights.higher_title'),
                    'body' => __('ui.insights.higher_body', [
                        'percent' => percent(abs($change), 0),
                        'current' => money($snapshot['spent']),
                        'previous' => money($lastMonth['spent']),
                    ]),
                ];
            } elseif ($change <= -10) {
                $insights[] = [
                    'icon' => 'bi-graph-down-arrow',
                    'tone' => 'success',
                    'title' => __('ui.insights.lower_title'),
                    'body' => __('ui.insights.lower_body', [
                        'percent' => percent(abs($change), 0),
                        'current' => money($snapshot['spent']),
                        'previous' => money($lastMonth['spent']),
                    ]),
                ];
            }
        }

        if ($snapshot['bills_overdue_count'] > 0) {
            $insights[] = [
                'icon' => 'bi-receipt-cutoff',
                'tone' => 'danger',
                'title' => __('ui.insights.bills_overdue_title'),
                'body' => __('ui.insights.bills_overdue_body', ['count' => $snapshot['bills_overdue_count']]),
            ];
        } elseif ($snapshot['next_bill'] !== null) {
            $insights[] = [
                'icon' => 'bi-calendar-check',
                'tone' => 'info',
                'title' => __('ui.insights.bill_due_title'),
                'body' => __('ui.insights.bill_due_body', [
                    'name' => $snapshot['next_bill']->name,
                    'amount' => money($snapshot['next_bill']->amount),
                    'days' => max(0, $snapshot['next_bill']->days_until_due),
                ]),
            ];
        }

        $goals = $this->summary->activeGoals($user, 1);

        if ($goals->isNotEmpty()) {
            $goal = $goals->first();

            $insights[] = [
                'icon' => 'bi-bullseye',
                'tone' => 'info',
                'title' => __('ui.insights.goal_title'),
                'body' => $goal->monthly_needed !== null
                    ? __('ui.insights.goal_body', [
                        'goal' => $goal->name,
                        'monthly' => money($goal->monthly_needed),
                        'deadline' => $goal->deadline->locale(app()->getLocale())->translatedFormat('M Y'),
                    ])
                    : __('ui.insights.goal_body_no_deadline', [
                        'goal' => $goal->name,
                        'remaining' => money($goal->remaining),
                    ]),
            ];
        }

        return array_slice($insights, 0, 4);
    }

    public function streak(User $user): int
    {
        return $this->streak->current($user);
    }
}
