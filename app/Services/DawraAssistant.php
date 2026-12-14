<?php

namespace App\Services;

use App\Enums\GoalStatus;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;

class DawraAssistant
{
    /**
     * Category keyword map used to understand short student questions.
     *
     * @var array<string, array<int, string>>
     */
    private const CATEGORY_KEYWORDS = [
        'food' => ['food', 'eat', 'eating', 'lunch', 'dinner', 'breakfast', 'coffee', 'grocery', 'restaurant', 'طعام', 'أكل', 'اكل', 'غداء', 'عشاء', 'فطار', 'قهوة', 'مطعم'],
        'transport' => ['transport', 'metro', 'uber', 'bus', 'taxi', 'ride', 'مواصلات', 'مترو', 'أوبر', 'اوبر', 'أتوبيس', 'اتوبيس', 'تاكسي', 'مواصلة'],
        'fun' => ['fun', 'entertainment', 'cinema', 'outing', 'game', 'ترفيه', 'سينما', 'خروج', 'لعب'],
        'shopping' => ['shopping', 'clothes', 'shoes', 'تسوق', 'ملابس', 'جزمة'],
        'bills' => ['bill', 'bills', 'internet', 'mobile', 'electricity', 'فاتورة', 'فواتير', 'إنترنت', 'انترنت', 'موبايل', 'كهرباء'],
        'subscriptions' => ['subscription', 'spotify', 'netflix', 'اشتراك', 'سبوتيفاي', 'نتفليكس'],
        'education' => ['education', 'course', 'book', 'printing', 'تعليم', 'كورس', 'كتاب', 'طباعة'],
        'health' => ['health', 'pharmacy', 'doctor', 'medicine', 'صحة', 'صيدلية', 'دكتور', 'دواء'],
        'housing' => ['rent', 'housing', 'سكن', 'إيجار', 'ايجار'],
    ];

    public function __construct(
        private readonly FinanceSummary $summary,
        private readonly DawraScore $score,
        private readonly OpenCodeClient $ai,
    ) {}

    /**
     * Answer a student question. OpenCode Go phrases the answer when configured;
     * otherwise the deterministic reply is used.
     */
    public function reply(User $user, string $message): string
    {
        $message = trim($message);

        if ($message === '') {
            return __('ui.assistant.empty_message');
        }

        $fallback = $this->deterministicReply($user, $message);

        if (! $this->ai->enabled()) {
            return $fallback;
        }

        return $this->ai->answer($this->context($user), $message, $fallback);
    }

    /**
     * Answer from the student's real Dawra data without an external model.
     */
    private function deterministicReply(User $user, string $message): string
    {
        $text = $this->normalize($message);
        $snapshot = $this->summary->snapshot($user);

        if ($this->hasAny($text, ['help', 'what can you do', 'ماذا تستطيع', 'مساعدة', 'ساعدني'])) {
            return __('ui.assistant.answers.help');
        }

        if ($this->hasAny($text, ['bill', 'bills', 'due', 'overdue', 'فاتورة', 'فواتير', 'مستحق', 'استحقاق', 'متأخر'])) {
            return $this->bills($user);
        }

        if ($this->hasAny($text, ['goal', 'goals', 'saving', 'save for', 'هدف', 'أهداف', 'اهداف', 'ادخار', 'أدخر', 'ادخر'])) {
            return $this->goal($user, $text);
        }

        if ($this->hasAny($text, ['afford', 'can i buy', 'أستطيع', 'استطيع', 'أقدر', 'اقدر', 'تحمل'])) {
            return $this->afford($message, $snapshot);
        }

        $category = $this->detectCategory($text);

        if ($category !== null) {
            return $this->category($user, $category, $snapshot);
        }

        if ($this->hasAny($text, ['safe', 'spend today', 'today', 'آمن', 'اليوم', 'أصرف', 'اصرف'])) {
            return $this->safe($snapshot);
        }

        if ($this->hasAny($text, ['spent', 'spend', 'how much', 'أنفقت', 'انفقت', 'صرفت', 'كم'])) {
            return $this->spent($snapshot);
        }

        if ($this->hasAny($text, ['score', 'grade', 'درجة', 'درجه', 'تقييم'])) {
            return $this->score($user, $snapshot);
        }

        if (preg_match('/\b(hi|hello|hey)\b/u', $text) === 1
            || $this->hasAny($text, ['مرحبا', 'أهلا', 'اهلا', 'السلام'])) {
            return $this->greeting($user, $snapshot);
        }

        return __('ui.assistant.answers.fallback');
    }

    /**
     * Compact, factual context for the external model. Every number here is real.
     */
    private function context(User $user): string
    {
        $snapshot = $this->summary->snapshot($user);
        $score = $this->score->for($user, $snapshot);

        $lines = [
            'Student: '.$user->name,
            'Month: '.$snapshot['month_label'],
            'Income: '.money($snapshot['income']),
            'Spent: '.money($snapshot['spent']),
            'Saved: '.money($snapshot['saved']),
            'Remaining: '.money($snapshot['remaining']),
            'Safe to spend today: '.money($snapshot['safe_daily']),
            'Days left: '.$snapshot['days_left'],
            'Dawra Score: '.$score['score'].'/100 ('.$score['grade_label'].')',
        ];

        $categories = [];

        foreach ($this->summary->categoryBreakdown($user, null, 5) as $slice) {
            $categories[] = $slice['name'].' '.money($slice['amount']);
        }

        if ($categories !== []) {
            $lines[] = 'Top categories: '.implode('; ', $categories);
        }

        $budgets = [];

        foreach ($this->summary->budgetOverview($user) as $budget) {
            $budgets[] = ($budget->category?->name ?? __('ui.categories.other'))
                .' '.money($budget->spent_amount).'/'.money($budget->amount);
        }

        if ($budgets !== []) {
            $lines[] = 'Budgets: '.implode('; ', $budgets);
        }

        $goals = [];

        foreach ($this->summary->activeGoals($user, 5) as $goal) {
            $goals[] = $goal->name
                .' '.money($goal->saved_amount).'/'.money($goal->target_amount)
                .($goal->deadline ? ' by '.$goal->deadline->toDateString() : '')
                .($goal->monthly_needed !== null ? ' (save '.money($goal->monthly_needed).'/month)' : '');
        }

        if ($goals !== []) {
            $lines[] = 'Savings goals: '.implode('; ', $goals);
        }

        $bills = [];

        foreach ($user->bills()->pending()->orderBy('due_date')->limit(5)->get() as $bill) {
            $bills[] = $bill->name
                .' '.money($bill->amount)
                .' due '.$bill->due_date->toDateString()
                .($bill->is_overdue ? ' (overdue)' : '');
        }

        if ($bills !== []) {
            $lines[] = 'Pending bills: '.implode('; ', $bills);
        }

        return implode("\n", $lines);
    }

    /**
     * @param  array<string, mixed>  $snapshot
     */
    private function greeting(User $user, array $snapshot): string
    {
        return __('ui.assistant.answers.greeting', [
            'name' => $user->name,
            'safe' => money($snapshot['safe_daily']),
            'days' => $snapshot['days_left'],
            'month' => $snapshot['month_label'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $snapshot
     */
    private function safe(array $snapshot): string
    {
        if ($snapshot['remaining'] <= 0) {
            return __('ui.assistant.answers.safe_none', [
                'spent' => money($snapshot['spent']),
                'income' => money($snapshot['income']),
            ]);
        }

        if ($snapshot['safe_daily'] < 50) {
            return __('ui.assistant.answers.safe_tight', [
                'safe' => money($snapshot['safe_daily']),
                'remaining' => money($snapshot['remaining']),
                'days' => $snapshot['days_left'],
            ]);
        }

        return __('ui.assistant.answers.safe', [
            'safe' => money($snapshot['safe_daily']),
            'remaining' => money($snapshot['remaining']),
            'days' => $snapshot['days_left'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $snapshot
     */
    private function spent(array $snapshot): string
    {
        return __('ui.assistant.answers.spent_total', [
            'spent' => money($snapshot['spent']),
            'income' => money($snapshot['income']),
            'percent' => percent($snapshot['spent_pct'], 1),
            'remaining' => money($snapshot['remaining']),
        ]);
    }

    private function category(User $user, Category $category, array $snapshot): string
    {
        $spent = (float) $user->transactions()
            ->expense()
            ->where('category_id', $category->id)
            ->forMonth($snapshot['month'])
            ->sum('amount');

        if ($spent <= 0) {
            return __('ui.assistant.answers.category_empty', ['category' => $category->name]);
        }

        $percentage = $snapshot['spent'] > 0 ? ($spent / $snapshot['spent']) * 100 : 0;
        $budget = $this->summary->budgetOverview($user, $snapshot['month'])
            ->firstWhere('category_id', $category->id);

        if ($budget === null) {
            return __('ui.assistant.answers.category_no_budget', [
                'category' => $category->name,
                'amount' => money($spent),
                'percent' => percent($percentage, 1),
            ]);
        }

        return __('ui.assistant.answers.category', [
            'category' => $category->name,
            'amount' => money($spent),
            'percent' => percent($percentage, 1),
            'budget' => money($budget->amount),
            'remaining' => money($budget->remaining),
        ]);
    }

    /**
     * @param  array<string, mixed>  $snapshot
     */
    private function afford(string $message, array $snapshot): string
    {
        if (! preg_match('/(\d+(?:[.,]\d+)?)/', $this->normalize($message), $matches)) {
            return __('ui.assistant.answers.afford_unknown');
        }

        $amount = (float) str_replace(',', '', $matches[1]);
        $safe = (float) $snapshot['safe_daily'];
        $remaining = (float) $snapshot['remaining'];
        $days = max(1, (int) $snapshot['days_left']);

        if ($amount <= $safe) {
            return __('ui.assistant.answers.afford_yes', [
                'amount' => money($amount),
                'safe' => money($safe),
                'after' => money($safe - $amount),
            ]);
        }

        if ($amount <= $remaining) {
            $after = max(0, ($remaining - $amount) / $days);

            return __('ui.assistant.answers.afford_tight', [
                'amount' => money($amount),
                'safe' => money($safe),
                'remaining' => money($remaining),
                'after' => money($after),
            ]);
        }

        return __('ui.assistant.answers.afford_no', [
            'amount' => money($amount),
            'remaining' => money($remaining),
        ]);
    }

    private function goal(User $user, string $text): string
    {
        $goals = $user->savingsGoals()
            ->where('status', GoalStatus::Active)
            ->withSum('contributions', 'amount')
            ->orderBy('deadline')
            ->get();

        if ($goals->isEmpty()) {
            return __('ui.assistant.answers.goal_none');
        }

        $goal = $goals->first(function ($goal) use ($text): bool {
            $words = array_filter(
                preg_split('/\s+/u', Str::lower($goal->name)) ?: [],
                fn (string $word): bool => mb_strlen($word) >= 4,
            );

            return $words !== [] && Str::contains($text, $words);
        }) ?? $goals->first();

        if ($goal->monthly_needed === null || $goal->deadline === null) {
            return __('ui.assistant.answers.goal_no_deadline', [
                'goal' => $goal->name,
                'saved' => money($goal->saved_amount),
                'target' => money($goal->target_amount),
                'percent' => percent($goal->progress, 0),
                'remaining' => money($goal->remaining),
            ]);
        }

        return __('ui.assistant.answers.goal', [
            'goal' => $goal->name,
            'saved' => money($goal->saved_amount),
            'target' => money($goal->target_amount),
            'percent' => percent($goal->progress, 0),
            'remaining' => money($goal->remaining),
            'deadline' => $goal->deadline->locale(app()->getLocale())->translatedFormat('M Y'),
            'monthly' => money($goal->monthly_needed),
        ]);
    }

    private function bills(User $user): string
    {
        $bills = $user->bills()
            ->pending()
            ->orderBy('due_date')
            ->get();

        if ($bills->isEmpty()) {
            return __('ui.assistant.answers.bills_none');
        }

        $overdue = $bills->filter(fn ($bill): bool => $bill->is_overdue);

        if ($overdue->isNotEmpty()) {
            return __('ui.assistant.answers.bills_overdue', [
                'count' => $overdue->count(),
                'total' => money($overdue->sum('amount')),
                'names' => $overdue->take(3)->pluck('name')->implode(', '),
            ]);
        }

        $next = $bills->first();

        return __('ui.assistant.answers.bills_due', [
            'names' => $bills->take(3)->pluck('name')->implode(', '),
            'total' => money($bills->sum('amount')),
            'name' => $next->name,
            'days' => max(0, $next->days_until_due),
        ]);
    }

    /**
     * @param  array<string, mixed>  $snapshot
     */
    private function score(User $user, array $snapshot): string
    {
        $score = $this->score->for($user, $snapshot);
        $parts = collect($score['parts'])->keyBy('key');

        return __('ui.assistant.answers.score', [
            'score' => $score['score'],
            'grade' => $score['grade_label'],
            'budgets' => $parts['budgets']['score'],
            'savings' => $parts['savings']['score'],
            'bills' => $parts['bills']['score'],
            'habit' => $parts['habit']['score'],
        ]);
    }

    private function detectCategory(string $text): ?Category
    {
        foreach (self::CATEGORY_KEYWORDS as $slug => $keywords) {
            if ($this->hasAny($text, $keywords)) {
                return Category::query()->where('slug', $slug)->first();
            }
        }

        return null;
    }

    /**
     * @param  array<int, string>  $needles
     */
    private function hasAny(string $text, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($text, $needle)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Lowercase the message and convert Arabic-Indic digits to Latin digits.
     */
    private function normalize(string $message): string
    {
        $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $latin = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        return Str::lower(str_replace($arabic, $latin, $message));
    }
}
