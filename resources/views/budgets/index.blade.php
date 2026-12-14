@extends('layouts.app')

@section('title', __('ui.budgets.title'))

@php
    $budgetedCategories = $budgets->pluck('category_id')->all();
    $left = $totalBudget - $totalSpent;
@endphp

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ __('ui.budgets.title') }}</h1>
            <p>{{ __('ui.budgets.subtitle') }}</p>
        </div>

        <div class="page-head-actions">
            <form method="GET" action="{{ route('budgets.index') }}" class="d-flex gap-2">
                <input type="month" class="form-control" name="month" value="{{ $month->format('Y-m') }}" onchange="this.form.submit()" aria-label="{{ __('ui.common.month') }}">
            </form>

            <form method="POST" action="{{ route('budgets.copy') }}">
                @csrf
                <input type="hidden" name="month" value="{{ $month->format('Y-m') }}">
                <button type="submit" class="btn btn-dawra-outline">
                    <i class="bi bi-copy me-1"></i>
                    {{ __('ui.budgets.copy_last_month') }}
                </button>
            </form>
        </div>
    </div>

    <div class="summary-strip mb-3">
        <div>
            <div class="label">{{ __('ui.budgets.total_budget') }}</div>
            <div class="value">{{ money($totalBudget) }}</div>
        </div>
        <div>
            <div class="label">{{ __('ui.budgets.total_spent') }}</div>
            <div class="value">{{ money($totalSpent) }}</div>
        </div>
        <div>
            <div class="label">{{ __('ui.budgets.total_left') }}</div>
            <div class="value {{ $left < 0 ? 'text-coral' : 'text-green' }}">{{ money($left) }}</div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="form-card">
                <div class="form-section-title">{{ __('ui.budgets.add') }}</div>
                <div class="form-section-sub">{{ $month->locale(app()->getLocale())->translatedFormat('F Y') }}</div>

                <form method="POST" action="{{ route('budgets.store') }}" novalidate>
                    @csrf
                    <input type="hidden" name="period" value="{{ $month->format('Y-m') }}">

                    <div class="mb-3">
                        <label class="form-label" for="category_id">{{ __('ui.budgets.category') }}</label>
                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">{{ __('ui.budgets.pick_category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((int) old('category_id') === $category->id)>
                                    {{ $category->icon }} {{ $category->name }}
                                    @if (in_array($category->id, $budgetedCategories, true)) — {{ __('ui.budgets.already_set') }} @endif
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="amount">{{ __('ui.budgets.amount') }}</label>
                        <div class="input-group">
                            <span class="input-group-text">{{ __('ui.common.egp') }}</span>
                            <input
                                type="number"
                                class="form-control @error('amount') is-invalid @enderror"
                                id="amount"
                                name="amount"
                                value="{{ old('amount') }}"
                                min="1"
                                max="1000000"
                                step="1"
                                required
                            >
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="alert_threshold">{{ __('ui.budgets.alert_threshold') }}</label>
                        <div class="input-group">
                            <input
                                type="number"
                                class="form-control @error('alert_threshold') is-invalid @enderror"
                                id="alert_threshold"
                                name="alert_threshold"
                                value="{{ old('alert_threshold', 80) }}"
                                min="50"
                                max="100"
                                step="5"
                            >
                            <span class="input-group-text">%</span>
                            @error('alert_threshold')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dawra w-100">
                        <i class="bi bi-plus-lg me-1"></i>
                        {{ __('ui.budgets.save') }}
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            @if ($budgets->isEmpty())
                <div class="dawra-card h-100">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-pie-chart"></i></div>
                        <h3>{{ __('ui.budgets.empty_title') }}</h3>
                        <p>{{ __('ui.budgets.empty_body') }}</p>
                        <form method="POST" action="{{ route('budgets.copy') }}">
                            @csrf
                            <input type="hidden" name="month" value="{{ $month->format('Y-m') }}">
                            <button type="submit" class="btn btn-dawra btn-sm">{{ __('ui.budgets.copy_last_month') }}</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($budgets as $budget)
                        <div class="col-md-6">
                            <div class="budget-card">
                                <div class="budget-top">
                                    <span class="budget-emoji">{{ $budget->category?->icon ?? '✨' }}</span>
                                    <div class="flex-grow-1">
                                        <div class="budget-name">{{ $budget->category?->name ?? __('ui.categories.other') }}</div>
                                        <div class="budget-sub">
                                            @if ($budget->is_exceeded)
                                                <span class="text-coral">{{ __('ui.budgets.over_budget') }}</span>
                                            @elseif ($budget->progress >= 80)
                                                <span class="text-amber">{{ __('ui.budgets.near_limit') }}</span>
                                            @else
                                                <span class="text-green">{{ __('ui.budgets.on_track') }}</span>
                                            @endif
                                            · {{ __('ui.budgets.alert_threshold') }} {{ $budget->alert_threshold }}%
                                        </div>
                                    </div>
                                    <span class="dawra-badge {{ $budget->is_exceeded ? 'dawra-badge-danger' : ($budget->progress >= 80 ? 'dawra-badge-warning' : 'dawra-badge-success') }}">
                                        {{ percent($budget->progress, 0) }}
                                    </span>
                                </div>

                                <div class="budget-numbers">
                                    <span class="budget-spent">{{ money($budget->spent_amount) }}</span>
                                    <span class="budget-of">{{ __('ui.common.of') }} {{ money($budget->amount) }}</span>
                                </div>

                                <div class="dawra-progress">
                                    <div class="bar {{ $budget->is_exceeded ? 'coral' : ($budget->progress >= 80 ? 'amber' : '') }}" style="width: {{ min(100, $budget->progress) }}%"></div>
                                </div>

                                <div class="budget-foot">
                                    <span>
                                        @if ($budget->is_exceeded)
                                            {{ __('ui.dashboard.budget_over', ['amount' => money($budget->spent_amount - (float) $budget->amount)]) }}
                                        @else
                                            {{ __('ui.dashboard.budget_left', ['amount' => money($budget->remaining)]) }}
                                        @endif
                                    </span>
                                </div>

                                <div class="budget-actions">
                                    <button
                                        type="button"
                                        class="btn btn-ghost btn-sm"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#edit-budget-{{ $budget->id }}"
                                        aria-expanded="false"
                                    >
                                        <i class="bi bi-sliders me-1"></i>
                                        {{ __('ui.common.edit') }}
                                    </button>

                                    <form method="POST" action="{{ route('budgets.destroy', $budget) }}" class="ms-auto" onsubmit="return confirm('{{ __('ui.budgets.delete_confirm') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-coral">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>

                                <div class="collapse" id="edit-budget-{{ $budget->id }}">
                                    <form method="POST" action="{{ route('budgets.update', $budget) }}" class="budget-edit">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="category_id" value="{{ $budget->category_id }}">
                                        <input type="hidden" name="period" value="{{ $month->format('Y-m') }}">

                                        <div class="row g-2 align-items-end">
                                            <div class="col-7">
                                                <label class="form-label" for="budget-amount-{{ $budget->id }}">{{ __('ui.budgets.amount') }}</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">{{ __('ui.common.egp') }}</span>
                                                    <input type="number" class="form-control" id="budget-amount-{{ $budget->id }}" name="amount" value="{{ (float) $budget->amount }}" min="1" step="1" required>
                                                </div>
                                            </div>
                                            <div class="col-5">
                                                <label class="form-label" for="budget-alert-{{ $budget->id }}">{{ __('ui.budgets.alert_threshold') }}</label>
                                                <div class="input-group">
                                                    <input type="number" class="form-control" id="budget-alert-{{ $budget->id }}" name="alert_threshold" value="{{ $budget->alert_threshold }}" min="50" max="100" step="5">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-dawra btn-sm w-100">{{ __('ui.budgets.update') }}</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
