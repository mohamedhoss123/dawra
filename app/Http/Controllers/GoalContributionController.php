<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGoalContributionRequest;
use App\Models\GoalContribution;
use App\Models\SavingsGoal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class GoalContributionController extends Controller
{
    public function store(StoreGoalContributionRequest $request, SavingsGoal $goal): RedirectResponse
    {
        Gate::authorize('update', $goal);

        DB::transaction(function () use ($request, $goal): void {
            $goal->contributions()->create([
                ...$request->validated(),
                'user_id' => $request->user()->id,
            ]);

            $goal->syncCompletion();
        });

        return redirect()
            ->route('goals.show', $goal)
            ->with('status', __('ui.goals.contribution_added'));
    }

    public function destroy(SavingsGoal $goal, GoalContribution $contribution): RedirectResponse
    {
        Gate::authorize('update', $goal);

        abort_unless($contribution->savings_goal_id === $goal->id, 404);

        DB::transaction(function () use ($goal, $contribution): void {
            $contribution->delete();
            $goal->syncCompletion();
        });

        return redirect()
            ->route('goals.show', $goal)
            ->with('status', __('ui.goals.contribution_removed'));
    }
}
