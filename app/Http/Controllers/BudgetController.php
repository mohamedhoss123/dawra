<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesMonth;
use App\Http\Requests\BudgetRequest;
use App\Models\Budget;
use App\Models\Category;
use App\Services\FinanceSummary;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BudgetController extends Controller
{
    use ResolvesMonth;

    public function __construct(private readonly FinanceSummary $summary) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $month = $this->resolveMonth($validated['month'] ?? null);
        $budgets = $this->summary->budgetOverview($request->user(), $month);

        return view('budgets.index', [
            'budgets' => $budgets,
            'categories' => Category::query()->expense()->orderBy('sort_order')->get(),
            'month' => $month,
            'totalBudget' => (float) $budgets->sum('amount'),
            'totalSpent' => (float) $budgets->sum('spent_amount'),
        ]);
    }

    public function store(BudgetRequest $request): RedirectResponse
    {
        Gate::authorize('create', Budget::class);

        $validated = $request->validated();
        $period = CarbonImmutable::createFromFormat('!Y-m', $validated['period']);

        Budget::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'category_id' => $validated['category_id'],
                'period' => $period->toDateTimeString(),
            ],
            [
                'amount' => $validated['amount'],
                'alert_threshold' => $validated['alert_threshold'] ?? 80,
                'alert_sent_at' => null,
            ],
        );

        return redirect()
            ->route('budgets.index', ['month' => $period->format('Y-m')])
            ->with('status', __('ui.budgets.saved'));
    }

    public function update(BudgetRequest $request, Budget $budget): RedirectResponse
    {
        Gate::authorize('update', $budget);

        $validated = $request->validated();

        $budget->update([
            'amount' => $validated['amount'],
            'alert_threshold' => $validated['alert_threshold'] ?? 80,
            'alert_sent_at' => null,
        ]);

        return back()->with('status', __('ui.budgets.updated'));
    }

    public function destroy(Budget $budget): RedirectResponse
    {
        Gate::authorize('delete', $budget);

        $budget->delete();

        return back()->with('status', __('ui.budgets.deleted'));
    }

    public function copyLastMonth(Request $request): RedirectResponse
    {
        Gate::authorize('create', Budget::class);

        $validated = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
        ]);

        $current = CarbonImmutable::createFromFormat('!Y-m', $validated['month']);
        $lastMonth = $current->subMonthNoOverflow();
        $lastBudgets = $request->user()->budgets()->forPeriod($lastMonth)->get();

        if ($lastBudgets->isEmpty()) {
            return back()->with('error', __('ui.budgets.nothing_to_copy'));
        }

        DB::transaction(function () use ($lastBudgets, $request, $current): void {
            foreach ($lastBudgets as $lastBudget) {
                Budget::query()->updateOrCreate(
                    [
                        'user_id' => $request->user()->id,
                        'category_id' => $lastBudget->category_id,
                        'period' => $current->toDateTimeString(),
                    ],
                    [
                        'amount' => $lastBudget->amount,
                        'alert_threshold' => $lastBudget->alert_threshold,
                        'alert_sent_at' => null,
                    ],
                );
            }
        });

        return back()->with('status', __('ui.budgets.copied', ['count' => $lastBudgets->count()]));
    }
}
