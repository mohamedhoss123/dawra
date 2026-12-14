@extends('layouts.app')

@section('title', __('ui.bills.title'))

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ __('ui.bills.title') }}</h1>
            <p>{{ __('ui.bills.subtitle') }}</p>
        </div>

        <div class="page-head-actions">
            <a href="{{ route('bills.create') }}" class="btn btn-dawra">
                <i class="bi bi-plus-lg me-1"></i>
                {{ __('ui.bills.add') }}
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="stat-label">{{ __('ui.bills.total_pending') }}</div>
                    <div class="stat-value">{{ money($totalPending) }}</div>
                    <div class="stat-foot"><i class="bi bi-receipt"></i> {{ $pendingBills->count() }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="stat-label">{{ __('ui.bills.overdue_count') }}</div>
                    <div class="stat-value {{ $overdueCount > 0 ? 'text-danger' : '' }}">{{ $overdueCount }}</div>
                    <div class="stat-foot"><i class="bi bi-exclamation-triangle"></i> {{ __('ui.bills.overdue') }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="stat-label">{{ __('ui.bills.due_soon_count') }}</div>
                    <div class="stat-value">{{ $dueSoonCount }}</div>
                    <div class="stat-foot"><i class="bi bi-clock"></i> {{ __('ui.bills.due_soon_count') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">{{ __('ui.bills.pending_list') }}</h2>
                <span class="badge text-bg-light">{{ $pendingBills->count() }}</span>
            </div>

            @if ($pendingBills->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon"><i class="bi bi-receipt"></i></div>
                    <h3>{{ __('ui.bills.empty_title') }}</h3>
                    <p>{{ __('ui.bills.empty_body') }}</p>
                    <a href="{{ route('bills.create') }}" class="btn btn-dawra btn-sm">{{ __('ui.bills.add') }}</a>
                </div>
            @else
                <div class="list-group list-group-flush">
                    @foreach ($pendingBills as $bill)
                        <div class="list-group-item d-flex align-items-center gap-3 px-0 py-3 {{ $bill->is_overdue ? 'bg-danger-subtle bg-opacity-10' : '' }}">
                            <span class="icon-chip lg {{ $bill->is_overdue ? 'coral' : 'gray' }}">
                                {{ $bill->category?->icon ?? '🧾' }}
                            </span>

                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="fw-bold text-truncate">{{ $bill->name }}</span>
                                    @if ($bill->is_overdue)
                                        <span class="badge text-bg-danger">{{ __('ui.bills.overdue') }}</span>
                                    @elseif ($bill->days_until_due === 0)
                                        <span class="badge text-bg-warning">{{ __('ui.bills.due_today') }}</span>
                                    @elseif ($bill->days_until_due <= 7)
                                        <span class="badge text-bg-warning">{{ __('ui.bills.due_in', ['days' => $bill->days_until_due]) }}</span>
                                    @endif
                                    @if ($bill->recurrence->value !== 'none')
                                        <span class="badge text-bg-light"><i class="bi bi-arrow-repeat me-1"></i>{{ $bill->recurrence->label() }}</span>
                                    @endif
                                </div>
                                <div class="fs-13 text-body-secondary">
                                    {{ $bill->due_date->locale(app()->getLocale())->translatedFormat('j M Y') }}
                                    @if ($bill->category)
                                        · {{ $bill->category->name }}
                                    @endif
                                </div>
                            </div>

                            <div class="text-end">
                                <div class="fw-bold text-nowrap">{{ money($bill->amount) }}</div>
                            </div>

                            <div class="d-flex align-items-center gap-1">
                                <form method="POST" action="{{ route('bills.paid', $bill) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success rounded-pill" title="{{ __('ui.bills.mark_paid') }}">
                                        <i class="bi bi-check2"></i>
                                        <span class="d-none d-xl-inline ms-1">{{ __('ui.bills.mark_paid') }}</span>
                                    </button>
                                </form>

                                <a href="{{ route('bills.edit', $bill) }}" class="btn btn-sm btn-outline-secondary rounded-pill" title="{{ __('ui.common.edit') }}">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form method="POST" action="{{ route('bills.destroy', $bill) }}" onsubmit="return confirm('{{ __('ui.bills.delete_confirm') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" title="{{ __('ui.common.delete') }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">{{ __('ui.bills.paid_history') }}</h2>
                <span class="badge text-bg-light">{{ $paidBills->count() }}</span>
            </div>

            @if ($paidBills->isEmpty())
                <p class="text-body-secondary mb-0">{{ __('ui.bills.no_paid') }}</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr class="text-body-secondary fs-13 text-uppercase">
                                <th>{{ __('ui.bills.name') }}</th>
                                <th>{{ __('ui.bills.paid_on_label') }}</th>
                                <th class="text-end">{{ __('ui.common.amount') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($paidBills as $bill)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span>{{ $bill->category?->icon ?? '🧾' }}</span>
                                            <span class="fw-semibold">{{ $bill->name }}</span>
                                        </div>
                                    </td>
                                    <td class="text-body-secondary fs-14">{{ $bill->paid_at?->locale(app()->getLocale())->translatedFormat('j M Y') }}</td>
                                    <td class="text-end fw-bold">{{ money($bill->amount) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
