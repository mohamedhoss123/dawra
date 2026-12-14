<?php

namespace App\Services;

use App\Enums\GoalStatus;
use App\Models\Budget;
use App\Models\Category;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class FinanceSummary
{
    /**
     * Build the headline numbers for a user's month.
     *
     * @return array<string, mixed>
     */
    public function snapshot(User $user, ?CarbonInterface $month = null): array
    {
        $month = CarbonImmutable::parse($month ?? now())->startOfMonth();
        $start = $month->toDateString();
        $end = $month->endOfMonth()->toDateString();
        $today = CarbonImmutable::today();

        $received = (float) $user->transactions()
            ->income()
            ->whereBetween('transaction_date', [$start, $end])
            ->sum('amount');

        $spent = (float) $user->transactions()
            ->expense()
            ->whereBetween('transaction_date', [$start, $end])
            ->sum('amount');

        $saved = (float) $user->goalContributions()
            ->whereBetween('contributed_on', [$start, $end])
            ->sum('amount');

        $plannedIncome = (float) $user->monthly_income;
        $income = max($plannedIncome, $received);
        $remaining = $income - $spent - $saved;
        $daysInMonth = (int) $month->daysInMonth;

        $daysLeft = match (true) {
            $month->isSameMonth($today) => (int) $today->diffInDays($month->endOfMonth(), false) + 1,
            $month->isFuture() => $daysInMonth,
            default => 0,
        };

        $safeDaily = $daysLeft > 0 ? max(0, $remaining) / $daysLeft : 0.0;
        $budgetSummary = $this->budgetTotals($user, $month);

        return [
            'month' => $month,
            'month_label' => $month->locale(app()->getLocale())->translatedFormat('F Y'),
            'is_current_month' => $month->isSameMonth($today),
            'days_in_month' => $daysInMonth,
            'days_left' => $daysLeft,
            'income' => round($income, 2),
            'planned_income' => round($plannedIncome, 2),
            'received' => round($received, 2),
            'spent' => round($spent, 2),
            'saved' => round($saved, 2),
            'remaining' => round($remaining, 2),
            'safe_daily' => round($safeDaily, 2),
            'spent_pct' => $income > 0 ? round(($spent / $income) * 100, 1) : 0.0,
            'saved_pct' => $income > 0 ? round(($saved / $income) * 100, 1) : 0.0,
            'budget_total' => $budgetSummary['total'],
            'budget_spent' => $budgetSummary['spent'],
            'budget_pct' => $budgetSummary['total'] > 0
                ? round(($budgetSummary['spent'] / $budgetSummary['total']) * 100, 1)
                : 0.0,
            'bills_due_total' => (float) $user->bills()->pending()->dueBetween($month->startOfMonth(), $month->endOfMonth())->sum('amount'),
            'bills_due_count' => $user->bills()->pending()->dueBetween($month->startOfMonth(), $month->endOfMonth())->count(),
            'bills_overdue_count' => $user->bills()->pending()->whereDate('due_date', '<', $today->toDateString())->count(),
            'next_bill' => $user->bills()->pending()->orderBy('due_date')->first(),
        ];
    }

    /**
     * @return array{total: float, spent: float}
     */
    private function budgetTotals(User $user, CarbonInterface $month): array
    {
        $budgets = $user->budgets()->with('category')->forPeriod($month)->get();

        if ($budgets->isEmpty()) {
            return ['total' => 0.0, 'spent' => 0.0];
        }

        $categoryIds = $budgets->pluck('category_id');

        $spent = (float) $user->transactions()
            ->expense()
            ->whereIn('category_id', $categoryIds)
            ->forMonth($month)
            ->sum('amount');

        return [
            'total' => (float) $budgets->sum('amount'),
            'spent' => $spent,
        ];
    }

    /**
     * Expenses grouped by category for a month, including a rolled-up "other" slice.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function categoryBreakdown(User $user, ?CarbonInterface $month = null, int $limit = 5): Collection
    {
        $month = $month ?? now();

        $rows = $user->transactions()
            ->expense()
            ->forMonth($month)
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $total = (float) $rows->sum();

        if ($total <= 0) {
            return collect();
        }

        $categories = Category::query()
            ->whereIn('id', $rows->keys()->filter())
            ->get()
            ->keyBy('id');

        $items = $rows->map(function ($amount, $categoryId) use ($categories, $total): array {
            $category = $categories->get($categoryId);

            return [
                'name' => $category?->name ?? __('ui.categories.other'),
                'icon' => $category->icon ?? '✨',
                'color' => $category->color ?? '#94A3B8',
                'amount' => (float) $amount,
                'percentage' => round(((float) $amount / $total) * 100, 1),
            ];
        })->sortByDesc('amount')->values();

        if ($items->count() <= $limit) {
            return $items;
        }

        $head = $items->take($limit);
        $tail = $items->slice($limit);
        $tailAmount = (float) $tail->sum('amount');

        $head->push([
            'name' => __('ui.categories.other'),
            'icon' => '🧩',
            'color' => '#94A3B8',
            'amount' => round($tailAmount, 2),
            'percentage' => round(($tailAmount / $total) * 100, 1),
        ]);

        return $head->values();
    }

    /**
     * Income and expense totals for the last N months.
     *
     * @return array{labels: array<int, string>, income: array<int, float>, expense: array<int, float>}
     */
    public function monthlyTrend(User $user, int $months = 6): array
    {
        $start = now()->startOfMonth()->subMonths($months - 1);
        $series = [];

        for ($i = 0; $i < $months; $i++) {
            $date = $start->copy()->addMonths($i);
            $series[$date->format('Y-m')] = [
                'label' => $date->locale(app()->getLocale())->translatedFormat('M'),
                'income' => 0.0,
                'expense' => 0.0,
            ];
        }

        $transactions = $user->transactions()
            ->where('transaction_date', '>=', $start->toDateString())
            ->get(['type', 'amount', 'transaction_date']);

        foreach ($transactions as $transaction) {
            $key = $transaction->transaction_date->format('Y-m');

            if (! isset($series[$key])) {
                continue;
            }

            if ($transaction->type->value === 'income') {
                $series[$key]['income'] += (float) $transaction->amount;
            } else {
                $series[$key]['expense'] += (float) $transaction->amount;
            }
        }

        return [
            'labels' => array_column($series, 'label'),
            'income' => array_map(fn (array $row): float => round($row['income'], 2), $series),
            'expense' => array_map(fn (array $row): float => round($row['expense'], 2), $series),
        ];
    }

    /**
     * Daily expense totals for a month.
     *
     * @return array{labels: array<int, int>, values: array<int, float>}
     */
    public function dailySpending(User $user, ?CarbonInterface $month = null): array
    {
        $month = ($month ?? now())->copy()->startOfMonth();
        $days = (int) $month->daysInMonth;
        $values = array_fill(1, $days, 0.0);

        $transactions = $user->transactions()
            ->expense()
            ->forMonth($month)
            ->get(['amount', 'transaction_date']);

        foreach ($transactions as $transaction) {
            $day = (int) $transaction->transaction_date->day;
            $values[$day] += (float) $transaction->amount;
        }

        return [
            'labels' => range(1, $days),
            'values' => array_map(fn (float $value): float => round($value, 2), array_values($values)),
        ];
    }

    /**
     * Budgets for a month with their spent amount attached.
     *
     * @return Collection<int, Budget>
     */
    public function budgetOverview(User $user, ?CarbonInterface $month = null): Collection
    {
        $month = $month ?? now();

        $budgets = $user->budgets()
            ->with('category')
            ->forPeriod($month)
            ->get();

        if ($budgets->isEmpty()) {
            return $budgets;
        }

        $spentByCategory = $user->transactions()
            ->expense()
            ->forMonth($month)
            ->whereIn('category_id', $budgets->pluck('category_id'))
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        foreach ($budgets as $budget) {
            $budget->setAttribute('spent_amount', (float) ($spentByCategory[$budget->category_id] ?? 0));
        }

        return $budgets;
    }

    /**
     * Active goals with their saved totals eager loaded.
     *
     * @return Collection<int, SavingsGoal>
     */
    public function activeGoals(User $user, int $limit = 3): Collection
    {
        return $user->savingsGoals()
            ->where('status', GoalStatus::Active)
            ->withSum('contributions', 'amount')
            ->orderByRaw('deadline IS NULL')
            ->orderBy('deadline')
            ->limit($limit)
            ->get();
    }

    /**
     * Latest transactions for the dashboard.
     *
     * @return Collection<int, Transaction>
     */
    public function recentTransactions(User $user, int $limit = 6): Collection
    {
        return $user->transactions()
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }
}
