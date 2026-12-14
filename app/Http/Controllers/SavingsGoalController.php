<?php

namespace App\Http\Controllers;

use App\Enums\GoalStatus;
use App\Http\Requests\StoreSavingsGoalRequest;
use App\Http\Requests\UpdateSavingsGoalRequest;
use App\Models\SavingsGoal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SavingsGoalController extends Controller
{
    public function index(Request $request): View
    {
        $goals = $request->user()
            ->savingsGoals()
            ->withSum('contributions', 'amount')
            ->orderBy('deadline')
            ->orderByDesc('id')
            ->get();

        return view('goals.index', [
            'activeGoals' => $goals->where('status', GoalStatus::Active)->values(),
            'completedGoals' => $goals->where('status', GoalStatus::Completed)->values(),
            'totalSaved' => (float) $goals->sum(fn (SavingsGoal $goal): float => $goal->saved_amount),
            'totalTarget' => (float) $goals->where('status', GoalStatus::Active)->sum('target_amount'),
        ]);
    }

    public function create(): View
    {
        return view('goals.create', [
            'goal' => new SavingsGoal([
                'icon' => '🎯',
                'color' => '#0E7A5F',
            ]),
        ]);
    }

    public function store(StoreSavingsGoalRequest $request): RedirectResponse
    {
        $goal = $request->user()->savingsGoals()->create([
            ...$request->validated(),
            'status' => GoalStatus::Active,
        ]);

        return redirect()
            ->route('goals.show', $goal)
            ->with('status', __('ui.goals.created'));
    }

    public function show(SavingsGoal $goal): View
    {
        Gate::authorize('view', $goal);

        return view('goals.show', [
            'goal' => $goal,
            'contributions' => $goal->contributions()
                ->orderByDesc('contributed_on')
                ->orderByDesc('id')
                ->paginate(10),
        ]);
    }

    public function edit(SavingsGoal $goal): View
    {
        Gate::authorize('update', $goal);

        return view('goals.edit', ['goal' => $goal]);
    }

    public function update(UpdateSavingsGoalRequest $request, SavingsGoal $goal): RedirectResponse
    {
        Gate::authorize('update', $goal);

        $goal->update($request->validated());
        $goal->syncCompletion();

        return redirect()
            ->route('goals.show', $goal)
            ->with('status', __('ui.goals.updated'));
    }

    public function destroy(SavingsGoal $goal): RedirectResponse
    {
        Gate::authorize('delete', $goal);

        $goal->delete();

        return redirect()
            ->route('goals.index')
            ->with('status', __('ui.goals.deleted'));
    }
}
