@extends('layouts.app')

@section('title', $goal->name)

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ __('ui.goals.title') }}</h1>
            <p>{{ $goal->name }}</p>
        </div>

        <div class="page-head-actions">
            <a href="{{ route('goals.index') }}" class="btn btn-dawra-outline">
                <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} me-1"></i>
                {{ __('ui.common.back') }}
            </a>
            <a href="{{ route('goals.edit', $goal) }}" class="btn btn-dawra-outline">
                <i class="bi bi-pencil me-1"></i>
                {{ __('ui.common.edit') }}
            </a>
            <form method="POST" action="{{ route('goals.destroy', $goal) }}" onsubmit="return confirm('{{ __('ui.goals.delete_confirm') }}')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger-soft">
                    <i class="bi bi-trash3 me-1"></i>
                    {{ __('ui.common.delete') }}
                </button>
            </form>
        </div>
    </div>

    <div class="goal-hero mb-3">
        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
            <div>
                <span class="goal-icon">{{ $goal->icon }}</span>
                <h1>{{ $goal->name }}</h1>
                <div class="sub">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ $goal->deadline ? $goal->deadline->locale(app()->getLocale())->translatedFormat('j F Y') : __('ui.goals.no_deadline') }}
                    · {{ $goal->status->label() }}
                </div>
            </div>

            <span class="dawra-badge {{ $goal->status->badgeClass() }}">{{ $goal->status->label() }}</span>
        </div>

        <div class="big">
            {{ money($goal->saved_amount) }}
            <small>{{ __('ui.common.of') }} {{ money($goal->target_amount) }}</small>
        </div>

        <div class="dawra-progress">
            <div class="bar" style="width: {{ min(100, $goal->progress) }}%"></div>
        </div>

        <div class="row g-2 mt-3">
            <div class="col-6 col-lg-3">
                <div class="goal-stat">
                    <div class="label">{{ __('ui.goals.progress_label') }}</div>
                    <div class="value">{{ percent($goal->progress, 1) }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="goal-stat">
                    <div class="label">{{ __('ui.goals.remaining') }}</div>
                    <div class="value">{{ money($goal->remaining) }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="goal-stat">
                    <div class="label">{{ __('ui.goals.monthly_needed_label') }}</div>
                    <div class="value">{{ $goal->monthly_needed !== null ? money($goal->monthly_needed) : '—' }}</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="goal-stat">
                    <div class="label">{{ __('ui.common.days_left', ['count' => '']) }}</div>
                    <div class="value">{{ $goal->days_left ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-3">{{ __('ui.goals.add_contribution') }}</h2>

                    <form method="POST" action="{{ route('goals.contributions.store', $goal) }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label class="form-label" for="contribution_amount">{{ __('ui.goals.contribution_amount') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ __('ui.common.egp') }}</span>
                                <input
                                    type="number"
                                    class="form-control @error('amount') is-invalid @enderror"
                                    id="contribution_amount"
                                    name="amount"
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

                        <div class="mb-3">
                            <label class="form-label" for="contributed_on">{{ __('ui.goals.contribution_date') }}</label>
                            <input
                                type="date"
                                class="form-control @error('contributed_on') is-invalid @enderror"
                                id="contributed_on"
                                name="contributed_on"
                                value="{{ now()->toDateString() }}"
                                max="{{ now()->toDateString() }}"
                                required
                            >
                            @error('contributed_on')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="note">{{ __('ui.goals.contribution_note') }} <span class="text-body-secondary fw-normal">({{ __('ui.common.optional') }})</span></label>
                            <input
                                type="text"
                                class="form-control @error('note') is-invalid @enderror"
                                id="note"
                                name="note"
                                maxlength="150"
                                placeholder="{{ __('ui.goals.contribution_note_placeholder') }}"
                            >
                            @error('note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-dawra w-100">
                            <i class="bi bi-plus-lg me-1"></i>
                            {{ __('ui.goals.add_contribution') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h6 fw-bold mb-0">{{ __('ui.goals.history') }}</h2>
                        <span class="badge text-bg-light">{{ $contributions->total() }}</span>
                    </div>

                    @if ($contributions->isEmpty())
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-piggy-bank"></i></div>
                            <h3>{{ __('ui.common.no_data') }}</h3>
                            <p>{{ __('ui.goals.no_contributions') }}</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr class="text-body-secondary fs-13 text-uppercase">
                                        <th>{{ __('ui.common.date') }}</th>
                                        <th>{{ __('ui.common.notes') }}</th>
                                        <th class="text-end">{{ __('ui.common.amount') }}</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($contributions as $contribution)
                                        <tr>
                                            <td class="text-nowrap">{{ $contribution->contributed_on->locale(app()->getLocale())->translatedFormat('j M Y') }}</td>
                                            <td>{{ $contribution->note ?: '—' }}</td>
                                            <td class="text-end fw-bold text-success">+ {{ money($contribution->amount) }}</td>
                                            <td class="text-end">
                                                <form method="POST" action="{{ route('goals.contributions.destroy', [$goal, $contribution]) }}" onsubmit="return confirm('{{ __('ui.goals.remove_contribution') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="{{ __('ui.common.delete') }}">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $contributions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
