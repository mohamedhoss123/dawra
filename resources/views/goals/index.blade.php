@extends('layouts.app')

@section('title', __('ui.goals.title'))

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ __('ui.goals.title') }}</h1>
            <p>{{ __('ui.goals.subtitle') }}</p>
        </div>

        <div class="page-head-actions">
            <a href="{{ route('goals.create') }}" class="btn btn-dawra">
                <i class="bi bi-plus-lg me-1"></i>
                {{ __('ui.goals.add') }}
            </a>
        </div>
    </div>

    <div class="summary-strip mb-3">
        <div>
            <div class="label">{{ __('ui.goals.total_saved') }}</div>
            <div class="value text-green">{{ money($totalSaved) }}</div>
        </div>
        <div>
            <div class="label">{{ __('ui.goals.total_target') }}</div>
            <div class="value">{{ money($totalTarget) }}</div>
        </div>
        <div>
            <div class="label">{{ __('ui.goals.active') }}</div>
            <div class="value">{{ $activeGoals->count() }}</div>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h5 mb-0">{{ __('ui.goals.active') }}</h2>
        <span class="fs-13 text-muted-dawra">{{ $activeGoals->count() }}</span>
    </div>

    @if ($activeGoals->isEmpty())
        <div class="dawra-card mb-4">
            <div class="empty-state">
                <div class="empty-icon"><i class="bi bi-bullseye"></i></div>
                <h3>{{ __('ui.goals.no_active') }}</h3>
                <p>{{ __('ui.goals.create_sub') }}</p>
                <a href="{{ route('goals.create') }}" class="btn btn-dawra btn-sm">{{ __('ui.goals.add') }}</a>
            </div>
        </div>
    @else
        <div class="row g-3 mb-4">
            @foreach ($activeGoals as $goal)
                <div class="col-md-6 col-xl-4">
                    <div class="goal-card">
                        <span class="goal-icon" style="background: {{ $goal->color }}1a;">{{ $goal->icon }}</span>

                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <h3>{{ $goal->name }}</h3>
                            <span class="dawra-badge {{ $goal->status->badgeClass() }}">{{ $goal->status->label() }}</span>
                        </div>

                        <div class="goal-deadline">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $goal->deadline ? $goal->deadline->locale(app()->getLocale())->translatedFormat('j M Y') : __('ui.goals.no_deadline') }}
                        </div>

                        <div class="dawra-progress mb-2">
                            <div class="bar" style="width: {{ min(100, $goal->progress) }}%; background: {{ $goal->color }};"></div>
                        </div>

                        <div class="d-flex justify-content-between align-items-baseline fs-13 fw-700 mb-3">
                            <span>{{ __('ui.goals.saved_of', ['saved' => money($goal->saved_amount), 'target' => money($goal->target_amount)]) }}</span>
                            <span class="goal-percent" style="color: {{ $goal->color }};">{{ percent($goal->progress, 0) }}</span>
                        </div>

                        <div class="goal-numbers">
                            <div>
                                <div class="text-muted-dawra fs-13">{{ __('ui.goals.remaining') }}</div>
                                <div class="saved">{{ money($goal->remaining) }}</div>
                            </div>
                            <div class="text-end">
                                <div class="text-muted-dawra fs-13">{{ __('ui.goals.monthly_needed_label') }}</div>
                                <div class="fw-800">{{ $goal->monthly_needed !== null ? money($goal->monthly_needed) : '—' }}</div>
                            </div>
                        </div>

                        <a href="{{ route('goals.show', $goal) }}" class="btn btn-dawra-outline btn-sm w-100 mt-3">
                            {{ __('ui.common.view') }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h5 mb-0">{{ __('ui.goals.completed') }}</h2>
        <span class="fs-13 text-muted-dawra">{{ $completedGoals->count() }}</span>
    </div>

    @if ($completedGoals->isEmpty())
        <div class="dawra-card">
            <p class="text-muted-dawra mb-0">{{ __('ui.goals.no_completed') }}</p>
        </div>
    @else
        <div class="row g-3">
            @foreach ($completedGoals as $goal)
                <div class="col-md-6 col-xl-4">
                    <div class="goal-card completed">
                        <span class="goal-icon" style="background: {{ $goal->color }}1a;">{{ $goal->icon }}</span>

                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <h3>{{ $goal->name }}</h3>
                            <span class="dawra-badge dawra-badge-success">{{ __('ui.goals.completed_badge') }}</span>
                        </div>

                        <div class="goal-deadline">
                            {{ money($goal->saved_amount) }} / {{ money($goal->target_amount) }}
                        </div>

                        <div class="dawra-progress mb-3">
                            <div class="bar" style="width: 100%;"></div>
                        </div>

                        <a href="{{ route('goals.show', $goal) }}" class="btn btn-dawra-outline btn-sm w-100 mt-auto">
                            {{ __('ui.common.view') }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
