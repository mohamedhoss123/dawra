@extends('layouts.app')

@section('title', __('ui.dashboard.title'))

@php
    $hour = (int) now()->format('G');
    $greeting = match (true) {
        $hour < 12 => __('ui.dashboard.greeting_morning', ['name' => auth()->user()->name]),
        $hour < 18 => __('ui.dashboard.greeting_afternoon', ['name' => auth()->user()->name]),
        default => __('ui.dashboard.greeting_evening', ['name' => auth()->user()->name]),
    };

    $daysElapsed = $snapshot['is_current_month'] ? max(1, (int) now()->day) : $snapshot['days_in_month'];
    $projected = $snapshot['spent'] > 0
        ? round(($snapshot['spent'] / $daysElapsed) * $snapshot['days_in_month'], 2)
        : 0.0;
    $projectedOver = max(0, $projected - $snapshot['income']);
@endphp

@section('content')
    <div class="greeting">
        <div>
            <h1>{{ $greeting }}</h1>
            <p>{{ __('ui.dashboard.subtitle', ['amount' => money($snapshot['safe_daily'])]) }}</p>
        </div>

        <div class="greeting-actions d-flex align-items-center gap-2 flex-wrap">
            <span class="month-chip">
                <i class="bi bi-calendar3"></i>
                {{ $snapshot['month_label'] }}
            </span>
            <a href="{{ route('transactions.create') }}" class="btn btn-dawra">
                <i class="bi bi-plus-lg me-1"></i>
                {{ __('ui.dashboard.add_transaction') }}
            </a>
        </div>
    </div>

    @if ($snapshot['income'] <= 0)
        <div class="alert alert-info d-flex align-items-start gap-2 mb-3" role="status">
            <i class="bi bi-info-circle mt-1"></i>
            <div>
                <strong class="d-block">{{ __('ui.dashboard.setup_title') }}</strong>
                {{ __('ui.dashboard.setup_body') }}
            </div>
            <a href="{{ route('transactions.create') }}" class="btn btn-dawra btn-sm ms-auto text-nowrap">
                {{ __('ui.dashboard.add_transaction') }}
            </a>
        </div>
    @endif

    <div class="row g-3 mb-3">
        <div class="col-lg-7">
            <div class="hero-balance">
                <div class="label">{{ __('ui.dashboard.money_left') }}</div>
                <div class="amount">{{ money($snapshot['remaining']) }}</div>
                <div class="meta">{{ __('ui.dashboard.of_income', ['income' => money($snapshot['income'])]) }}</div>

                <div class="progress" role="progressbar" aria-valuenow="{{ min(100, $snapshot['spent_pct']) }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar" style="width: {{ min(100, $snapshot['spent_pct']) }}%"></div>
                </div>

                <div class="hero-foot">
                    <span>{{ __('ui.dashboard.spent_so_far', ['percent' => percent($snapshot['spent_pct'], 1)]) }}</span>
                    <span>{{ __('ui.common.days_left', ['count' => $snapshot['days_left']]) }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="safe-card">
                <div>
                    <div class="safe-label">{{ __('ui.dashboard.safe_to_spend') }}</div>
                    <div class="safe-value">{{ money($snapshot['safe_daily']) }}</div>
                    <div class="safe-hint">
                        {{ __('ui.dashboard.safe_hint', ['days' => $snapshot['days_left']]) }}
                    </div>
                </div>
                <span class="safe-badge">
                    <i class="bi bi-lightning-charge-fill me-1"></i>
                    {{ __('ui.dashboard.safe_badge') }}
                </span>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span class="stat-icon bg-green-soft text-green"><i class="bi bi-arrow-down-left"></i></span>
                <div class="stat-label">{{ __('ui.dashboard.income') }}</div>
                <div class="stat-value">{{ money($snapshot['income']) }}</div>
                <div class="stat-foot">
                    <i class="bi bi-calendar-check"></i>
                    {{ $snapshot['month_label'] }}
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span class="stat-icon" style="background:#fdecec;color:var(--dawra-coral);"><i class="bi bi-arrow-up-right"></i></span>
                <div class="stat-label">{{ __('ui.dashboard.spent') }}</div>
                <div class="stat-value">{{ money($snapshot['spent']) }}</div>
                <div class="stat-foot">
                    <i class="bi bi-pie-chart"></i>
                    {{ percent($snapshot['spent_pct'], 1) }}
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span class="stat-icon" style="background:#f1ecff;color:#7c5cd6;"><i class="bi bi-piggy-bank"></i></span>
                <div class="stat-label">{{ __('ui.dashboard.saved') }}</div>
                <div class="stat-value">{{ money($snapshot['saved']) }}</div>
                <div class="stat-foot">
                    <i class="bi bi-graph-up"></i>
                    {{ percent($snapshot['saved_pct'], 1) }}
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span class="stat-icon" style="background:#fdf4e0;color:#b07c12;"><i class="bi bi-receipt"></i></span>
                <div class="stat-label">{{ __('ui.dashboard.bills_due') }}</div>
                <div class="stat-value">{{ money($snapshot['bills_due_total']) }}</div>
                <div class="stat-foot">
                    <i class="bi bi-clock"></i>
                    {{ __('ui.dashboard.bills_due_foot', ['count' => $snapshot['bills_due_count']]) }}
                </div>
            </div>
        </div>
    </div>

    @if ($snapshot['spent'] > 0)
        <div class="alert {{ $projectedOver > 0 ? 'alert-danger' : 'alert-success' }} d-flex align-items-start gap-2 mb-3" role="status">
            <i class="bi bi-graph-up-arrow mt-1"></i>
            <div>
                <strong class="d-block">{{ __('ui.insights.forecast_title') }}</strong>
                @if ($projectedOver > 0)
                    {{ __('ui.insights.forecast_over', ['projected' => money($projected), 'over' => money($projectedOver)]) }}
                @else
                    {{ __('ui.insights.forecast_body', ['projected' => money($projected), 'income' => money($snapshot['income'])]) }}
                @endif
            </div>
        </div>
    @endif

    <div class="row g-3 mb-3">
        <div class="col-lg-5">
            <div class="dawra-card h-100">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">{{ __('ui.dashboard.spending_breakdown') }}</h2>
                        <p class="card-subtitle">{{ $snapshot['month_label'] }}</p>
                    </div>
                    <a href="{{ route('insights.index') }}" class="fs-13 fw-700">{{ __('ui.common.view_all') }}</a>
                </div>

                @if ($breakdown->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-pie-chart"></i></div>
                        <h3>{{ __('ui.common.no_data') }}</h3>
                        <p>{{ __('ui.dashboard.no_transactions') }}</p>
                        <a href="{{ route('transactions.create') }}" class="btn btn-dawra btn-sm">{{ __('ui.dashboard.add_transaction') }}</a>
                    </div>
                @else
                    <div class="row g-3 align-items-center">
                        <div class="col-sm-6">
                            <div class="chart-box doughnut" style="min-width: 200px;">
                                <canvas id="breakdownChart" aria-label="{{ __('ui.dashboard.spending_breakdown') }}" role="img"></canvas>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="chart-legend">
                                @foreach ($breakdown as $slice)
                                    <div class="chart-legend-item">
                                        <span class="dot" style="background: {{ $slice['color'] }}"></span>
                                        <span>{{ $slice['icon'] }} {{ $slice['name'] }}</span>
                                        <span class="val">{{ money($slice['amount']) }}</span>
                                        <span class="pct">{{ percent($slice['percentage'], 0) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-7">
            <div class="dawra-card h-100">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">{{ __('ui.dashboard.recent_transactions') }}</h2>
                        <p class="card-subtitle">{{ __('ui.transactions.subtitle') }}</p>
                    </div>
                    <a href="{{ route('transactions.index') }}" class="fs-13 fw-700">{{ __('ui.common.view_all') }}</a>
                </div>

                @if ($recentTransactions->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-receipt"></i></div>
                        <h3>{{ __('ui.common.no_data') }}</h3>
                        <p>{{ __('ui.dashboard.no_transactions') }}</p>
                        <a href="{{ route('transactions.create') }}" class="btn btn-dawra btn-sm">{{ __('ui.dashboard.add_transaction') }}</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="dawra-table">
                            <tbody>
                                @foreach ($recentTransactions as $transaction)
                                    <tr>
                                        <td style="width:52px;">
                                            <span class="icon-chip" style="width:38px;height:38px;border-radius:11px;font-size:.9rem;background:{{ $transaction->category?->color ?? '#94A3B8' }}1a;color:{{ $transaction->category?->color ?? '#94A3B8' }};">
                                                {{ $transaction->category?->icon ?? '✨' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="cell-main">{{ $transaction->description ?: ($transaction->category?->name ?? __('ui.categories.other')) }}</div>
                                            <div class="cell-sub">
                                                {{ $transaction->category?->name ?? __('ui.categories.other') }}
                                                · {{ $transaction->transaction_date->locale(app()->getLocale())->translatedFormat('j M') }}
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <span class="amount {{ $transaction->type->value === 'income' ? 'income' : 'expense' }}">
                                                {{ $transaction->type->sign() }} {{ money($transaction->amount) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="dawra-card h-100">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">{{ __('ui.dashboard.budgets') }}</h2>
                        <p class="card-subtitle">{{ money($snapshot['budget_spent']) }} / {{ money($snapshot['budget_total']) }}</p>
                    </div>
                    <a href="{{ route('budgets.index') }}" class="fs-13 fw-700">{{ __('ui.common.view_all') }}</a>
                </div>

                @if ($budgets->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-pie-chart"></i></div>
                        <h3>{{ __('ui.common.no_data') }}</h3>
                        <p>{{ __('ui.dashboard.no_budgets') }}</p>
                        <a href="{{ route('budgets.index') }}" class="btn btn-dawra btn-sm">{{ __('ui.budgets.add') }}</a>
                    </div>
                @else
                    @foreach ($budgets->take(5) as $budget)
                        <div class="budget-mini">
                            <div class="budget-mini-head">
                                <span class="cat">
                                    <span class="emoji">{{ $budget->category?->icon ?? '✨' }}</span>
                                    {{ $budget->category?->name ?? __('ui.categories.other') }}
                                </span>
                                <span class="nums">{{ money($budget->spent_amount) }} / {{ money($budget->amount) }}</span>
                            </div>
                            <div class="dawra-progress thin">
                                <div class="bar {{ $budget->is_exceeded ? 'coral' : ($budget->progress >= 80 ? 'amber' : '') }}" style="width: {{ min(100, $budget->progress) }}%"></div>
                            </div>
                            <div class="d-flex justify-content-between mt-1 fs-13 fw-700 {{ $budget->is_exceeded ? 'text-coral' : 'text-muted-dawra' }}">
                                <span>{{ $budget->is_exceeded ? __('ui.dashboard.budget_over', ['amount' => money($budget->spent_amount - (float) $budget->amount)]) : __('ui.dashboard.budget_left', ['amount' => money($budget->remaining)]) }}</span>
                                <span>{{ percent($budget->progress, 0) }}</span>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="col-lg-6">
            <div class="dawra-card h-100">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">{{ __('ui.dashboard.goals') }}</h2>
                        <p class="card-subtitle">{{ __('ui.goals.subtitle') }}</p>
                    </div>
                    <a href="{{ route('goals.index') }}" class="fs-13 fw-700">{{ __('ui.common.view_all') }}</a>
                </div>

                @if ($goals->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-bullseye"></i></div>
                        <h3>{{ __('ui.common.no_data') }}</h3>
                        <p>{{ __('ui.dashboard.no_goals') }}</p>
                        <a href="{{ route('goals.create') }}" class="btn btn-dawra btn-sm">{{ __('ui.goals.add') }}</a>
                    </div>
                @else
                    @foreach ($goals as $goal)
                        <div class="goal-mini">
                            <span class="goal-icon" style="background: {{ $goal->color }}1a;">{{ $goal->icon }}</span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex justify-content-between align-items-baseline gap-2">
                                    <span class="goal-name text-truncate">{{ $goal->name }}</span>
                                    <span class="fs-13 fw-800 text-green">{{ percent($goal->progress, 0) }}</span>
                                </div>
                                <div class="goal-meta">
                                    {{ money($goal->saved_amount) }} / {{ money($goal->target_amount) }}
                                    @if ($goal->monthly_needed !== null)
                                        · {{ __('ui.goals.monthly_needed', ['amount' => money($goal->monthly_needed)]) }}
                                    @endif
                                </div>
                                <div class="dawra-progress thin mt-2">
                                    <div class="bar" style="width: {{ min(100, $goal->progress) }}%; background: {{ $goal->color }};"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="dawra-card h-100">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">{{ __('ui.dashboard.upcoming_bills') }}</h2>
                        <p class="card-subtitle">{{ __('ui.bills.subtitle') }}</p>
                    </div>
                    <a href="{{ route('bills.index') }}" class="fs-13 fw-700">{{ __('ui.common.view_all') }}</a>
                </div>

                @if ($upcomingBills->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-receipt"></i></div>
                        <h3>{{ __('ui.common.no_data') }}</h3>
                        <p>{{ __('ui.dashboard.no_bills') }}</p>
                        <a href="{{ route('bills.create') }}" class="btn btn-dawra btn-sm">{{ __('ui.bills.add') }}</a>
                    </div>
                @else
                    @foreach ($upcomingBills as $bill)
                        <div class="bill-mini {{ $bill->is_overdue ? 'overdue' : '' }}">
                            <span class="bill-icon">{{ $bill->category?->icon ?? '🧾' }}</span>
                            <div class="min-w-0">
                                <div class="bill-name text-truncate">{{ $bill->name }}</div>
                                <div class="bill-due">
                                    @if ($bill->is_overdue)
                                        {{ __('ui.dashboard.overdue') }} · {{ $bill->due_date->locale(app()->getLocale())->translatedFormat('j M') }}
                                    @elseif ($bill->days_until_due === 0)
                                        {{ __('ui.dashboard.due_today') }}
                                    @else
                                        {{ __('ui.dashboard.due_in', ['days' => $bill->days_until_due]) }}
                                    @endif
                                </div>
                            </div>
                            <span class="bill-amount">{{ money($bill->amount) }}</span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="col-lg-5">
            <div class="dawra-card h-100">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">{{ __('ui.dashboard.score') }}</h2>
                        <p class="card-subtitle">{{ __('ui.dashboard.score_sub') }}</p>
                    </div>
                    <span class="dawra-badge {{ $score['score'] >= 60 ? 'dawra-badge-success' : ($score['score'] >= 40 ? 'dawra-badge-warning' : 'dawra-badge-danger') }}">
                        {{ $score['grade_label'] }}
                    </span>
                </div>

                <div class="score-ring sm" style="--score: {{ $score['score'] }};">
                    <div class="score-ring-inner">
                        <div class="value">{{ $score['score'] }}</div>
                        <span class="total">{{ __('ui.score.out_of') }}</span>
                    </div>
                </div>

                <div class="score-parts">
                    @foreach ($score['parts'] as $part)
                        <div class="score-part">
                            <span class="part-label"><i class="bi {{ $part['icon'] }}"></i> {{ $part['label'] }}</span>
                            <span class="part-value">{{ $part['score'] }}</span>
                            <div class="dawra-progress thin">
                                <div class="bar {{ $part['score'] >= 60 ? '' : 'amber' }}" style="width: {{ $part['score'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="divider"></div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="streak-chip">
                        <i class="bi bi-fire"></i>
                        {{ $streak > 0 ? __('ui.dashboard.streak', ['count' => $streak]) : __('ui.dashboard.streak_zero') }}
                    </span>
                    <span class="fs-13 fw-700 text-muted-dawra">{{ $achievements['unlocked'] }} / {{ $achievements['total'] }}</span>
                </div>

                <div class="achievement-strip mt-3">
                    @foreach ($achievements['badges'] as $badge)
                        <span class="achievement-pill {{ $badge['unlocked'] ? 'unlocked' : '' }}" title="{{ $badge['description'] }}">
                            {{ $badge['icon'] }} {{ $badge['title'] }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-12">
            <div class="dawra-card">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">{{ __('ui.dashboard.insights') }}</h2>
                        <p class="card-subtitle">{{ __('ui.insights.subtitle') }}</p>
                    </div>
                    <a href="{{ route('insights.index') }}" class="fs-13 fw-700">{{ __('ui.dashboard.view_insights') }}</a>
                </div>

                <div class="row g-3">
                    @forelse ($insights as $insight)
                        <div class="col-md-6">
                            <div class="insight-item {{ $insight['tone'] }}">
                                <span class="icon"><i class="bi {{ $insight['icon'] }}"></i></span>
                                <div>
                                    <div class="insight-title">{{ $insight['title'] }}</div>
                                    <p class="insight-body">{{ $insight['body'] }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-muted-dawra mb-0">{{ __('ui.common.no_data') }}</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if ($breakdown->isNotEmpty())
        <script>
            window.addEventListener('load', function () {
                const canvas = document.getElementById('breakdownChart');
                if (!canvas || typeof Chart === 'undefined') return;

                const isRtl = document.documentElement.dir === 'rtl';

                new Chart(canvas, {
                    type: 'doughnut',
                    data: {
                        labels: @json($breakdown->pluck('name')),
                        datasets: [{
                            data: @json($breakdown->pluck('amount')),
                            backgroundColor: @json($breakdown->pluck('color')),
                            borderWidth: 0,
                            hoverOffset: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                rtl: isRtl,
                                callbacks: {
                                    label: function (context) {
                                        return context.label + ': ' + Number(context.raw).toLocaleString() + ' {{ __('ui.common.egp') }}';
                                    },
                                },
                            },
                        },
                    },
                });
            });
        </script>
    @endif
@endpush
