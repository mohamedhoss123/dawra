@extends('layouts.app')

@section('title', __('ui.insights.title'))

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ __('ui.insights.title') }}</h1>
            <p>{{ __('ui.insights.subtitle') }}</p>
        </div>

        <div class="page-head-actions">
            <span class="month-chip">
                <i class="bi bi-calendar3"></i>
                {{ $snapshot['month_label'] }}
            </span>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-1">{{ __('ui.insights.score_title') }}</h2>
                    <p class="fs-13 text-body-secondary">{{ __('ui.insights.score_sub') }}</p>

                    <div class="score-ring mx-auto my-3" style="--score: {{ $score['score'] }};">
                        <div class="score-ring-inner">
                            <div class="value">{{ $score['score'] }}</div>
                            <span class="total">{{ __('ui.score.out_of') }}</span>
                        </div>
                    </div>

                    <div class="text-center mb-3">
                        <span class="badge rounded-pill text-bg-success">{{ $score['grade_label'] }}</span>
                    </div>

                    <div class="d-grid gap-2">
                        @foreach ($score['parts'] as $part)
                            <div>
                                <div class="d-flex justify-content-between fs-13 fw-semibold">
                                    <span><i class="bi {{ $part['icon'] }} me-1"></i>{{ $part['label'] }}</span>
                                    <span>{{ $part['score'] }}</span>
                                </div>
                                <div class="progress mt-1" style="height:6px;">
                                    <div class="progress-bar bg-success" style="width: {{ $part['score'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-1">{{ __('ui.insights.breakdown_title') }}</h2>
                    <p class="fs-13 text-body-secondary">{{ __('ui.insights.breakdown_sub') }}</p>

                    @if ($breakdown->isEmpty())
                        <div class="chart-empty">{{ __('ui.insights.no_data') }}</div>
                    @else
                        <div class="row g-3 align-items-center">
                            <div class="col-md-6">
                                <div class="chart-box doughnut">
                                    <canvas id="insightsBreakdown"></canvas>
                                </div>
                            </div>
                            <div class="col-md-6">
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
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-1">{{ __('ui.insights.trend_title') }}</h2>
                    <p class="fs-13 text-body-secondary">{{ __('ui.insights.trend_sub') }}</p>

                    <div class="chart-box bars">
                        <canvas id="insightsTrend"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-1">{{ __('ui.insights.daily_title') }}</h2>
                    <p class="fs-13 text-body-secondary">{{ __('ui.insights.daily_sub') }}</p>

                    <div class="chart-box line">
                        <canvas id="insightsDaily"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-1">{{ __('ui.insights.tips_title') }}</h2>
                    <p class="fs-13 text-body-secondary">{{ __('ui.insights.tips_sub') }}</p>

                    <div class="d-grid gap-2">
                        @forelse ($insights as $insight)
                            <div class="insight-item {{ $insight['tone'] }}">
                                <span class="icon"><i class="bi {{ $insight['icon'] }}"></i></span>
                                <div>
                                    <div class="insight-title">{{ $insight['title'] }}</div>
                                    <p class="insight-body">{{ $insight['body'] }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-body-secondary mb-0">{{ __('ui.common.no_data') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="h6 fw-bold mb-1">{{ __('ui.insights.achievements_title') }}</h2>
                            <p class="fs-13 text-body-secondary mb-0">
                                {{ __('ui.insights.achievements_sub', ['unlocked' => $achievements['unlocked'], 'total' => $achievements['total']]) }}
                            </p>
                        </div>
                        <span class="badge text-bg-light">{{ $achievements['unlocked'] }} / {{ $achievements['total'] }}</span>
                    </div>

                    <div class="row g-2 mt-3">
                        @foreach ($achievements['badges'] as $badge)
                            <div class="col-sm-6">
                                <div class="border rounded-3 p-3 h-100 {{ $badge['unlocked'] ? 'bg-warning-subtle border-warning-subtle' : 'bg-body-tertiary' }}">
                                    <div class="fs-4">{{ $badge['icon'] }}</div>
                                    <div class="fw-bold fs-14 mt-1">{{ $badge['title'] }}</div>
                                    <div class="fs-13 text-body-secondary">{{ $badge['description'] }}</div>
                                    <div class="fs-13 fw-semibold mt-2 {{ $badge['unlocked'] ? 'text-success' : 'text-body-secondary' }}">
                                        <i class="bi {{ $badge['unlocked'] ? 'bi-unlock' : 'bi-lock' }} me-1"></i>
                                        {{ $badge['unlocked'] ? __('ui.achievements.unlocked') : __('ui.achievements.locked') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.addEventListener('load', function () {
            if (typeof Chart === 'undefined') return;

            const isRtl = document.documentElement.dir === 'rtl';
            const currency = @json(__('ui.common.egp'));
            const money = function (value) {
                return Number(value).toLocaleString() + ' ' + currency;
            };

            Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
            Chart.defaults.color = '#52645e';

            @if ($breakdown->isNotEmpty())
            new Chart(document.getElementById('insightsBreakdown'), {
                type: 'doughnut',
                data: {
                    labels: @json($breakdown->pluck('name')),
                    datasets: [{
                        data: @json($breakdown->pluck('amount')),
                        backgroundColor: @json($breakdown->pluck('color')),
                        borderWidth: 0,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: { display: false },
                        tooltip: { rtl: isRtl, callbacks: { label: (ctx) => ctx.label + ': ' + money(ctx.raw) } },
                    },
                },
            });
            @endif

            new Chart(document.getElementById('insightsTrend'), {
                type: 'bar',
                data: {
                    labels: @json($trend['labels']),
                    datasets: [
                        {
                            label: @json(__('ui.insights.income')),
                            data: @json($trend['income']),
                            backgroundColor: '#0E7A5F',
                            borderRadius: 6,
                        },
                        {
                            label: @json(__('ui.insights.expense')),
                            data: @json($trend['expense']),
                            backgroundColor: '#D7F26A',
                            borderRadius: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
                        tooltip: { rtl: isRtl, callbacks: { label: (ctx) => ctx.dataset.label + ': ' + money(ctx.raw) } },
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#eef1ec' }, ticks: { callback: (value) => Number(value).toLocaleString() } },
                        x: { grid: { display: false } },
                    },
                },
            });

            new Chart(document.getElementById('insightsDaily'), {
                type: 'line',
                data: {
                    labels: @json($daily['labels']),
                    datasets: [{
                        label: @json(__('ui.insights.expense')),
                        data: @json($daily['values']),
                        borderColor: '#0E7A5F',
                        backgroundColor: 'rgba(14, 122, 95, .12)',
                        fill: true,
                        tension: .35,
                        pointRadius: 0,
                        borderWidth: 2,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { rtl: isRtl, callbacks: { label: (ctx) => money(ctx.raw) } },
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#eef1ec' }, ticks: { callback: (value) => Number(value).toLocaleString() } },
                        x: { grid: { display: false }, ticks: { maxTicksLimit: 10 } },
                    },
                },
            });
        });
    </script>
@endpush
