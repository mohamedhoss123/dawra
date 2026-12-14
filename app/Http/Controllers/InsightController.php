<?php

namespace App\Http\Controllers;

use App\Services\AchievementService;
use App\Services\DawraScore;
use App\Services\FinanceSummary;
use App\Services\InsightService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InsightController extends Controller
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

        return view('insights.index', [
            'snapshot' => $snapshot,
            'breakdown' => $this->summary->categoryBreakdown($user, null, 8),
            'trend' => $this->summary->monthlyTrend($user, 6),
            'daily' => $this->summary->dailySpending($user),
            'score' => $this->score->for($user, $snapshot),
            'insights' => $this->insights->for($user, $snapshot),
            'achievements' => $this->achievements->for($user, $snapshot),
        ]);
    }
}
