<?php

namespace App\Http\Controllers;

use App\Services\AchievementService;
use App\Services\DawraScore;
use App\Services\FinanceSummary;
use App\Services\InsightService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly FinanceSummary $summary,
        private readonly InsightService $insights,
        private readonly DawraScore $score,
        private readonly AchievementService $achievements,
    ) {}

    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $snapshot = $this->summary->snapshot($user);
        $breakdown = $this->summary->categoryBreakdown($user);
        $recentTransactions = $this->summary->recentTransactions($user);
        $budgets = $this->summary->budgetOverview($user);
        $goals = $this->summary->activeGoals($user);

        return view('dashboard', [
            'snapshot' => $snapshot,
            'breakdown' => $breakdown,
            'recentTransactions' => $recentTransactions,
            'budgets' => $budgets,
            'goals' => $goals,
            'insights' => $this->insights->for($user, $snapshot),
            'score' => $this->score->for($user, $snapshot),
            'achievements' => $this->achievements->for($user, $snapshot),
            'streak' => $this->insights->streak($user),
            'upcomingBills' => $user->bills()->pending()->with('category')->orderBy('due_date')->limit(4)->get(),
        ]);
    }
}
