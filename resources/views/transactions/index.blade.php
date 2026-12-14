@extends('layouts.app')

@section('title', __('ui.transactions.title'))

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ __('ui.transactions.title') }}</h1>
            <p>{{ __('ui.transactions.subtitle') }}</p>
        </div>

        <div class="page-head-actions">
            <a href="{{ route('transactions.export', request()->query()) }}" class="btn btn-dawra-outline">
                <i class="bi bi-download me-1"></i>
                {{ __('ui.transactions.export_csv') }}
            </a>
            <a href="{{ route('transactions.create') }}" class="btn btn-dawra">
                <i class="bi bi-plus-lg me-1"></i>
                {{ __('ui.transactions.add') }}
            </a>
        </div>
    </div>

    <div class="summary-strip mb-3">
        <div>
            <div class="label">{{ __('ui.transactions.income_total') }}</div>
            <div class="value text-green">{{ money($snapshot['received']) }}</div>
        </div>
        <div>
            <div class="label">{{ __('ui.transactions.expense_total') }}</div>
            <div class="value">{{ money($snapshot['spent']) }}</div>
        </div>
        <div>
            <div class="label">{{ __('ui.transactions.net') }}</div>
            <div class="value {{ $snapshot['received'] - $snapshot['spent'] >= 0 ? 'text-green' : 'text-coral' }}">
                {{ money($snapshot['received'] - $snapshot['spent']) }}
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('transactions.index') }}" class="filter-bar">
        <div class="row g-2 align-items-end">
            <div class="col-6 col-md-3 col-lg-2">
                <label class="form-label" for="month">{{ __('ui.common.month') }}</label>
                <input type="month" class="form-control" id="month" name="month" value="{{ $month->format('Y-m') }}">
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <label class="form-label" for="type">{{ __('ui.transactions.type') }}</label>
                <select class="form-select" id="type" name="type">
                    <option value="">{{ __('ui.transactions.all_types') }}</option>
                    @foreach (\App\Enums\TransactionType::cases() as $type)
                        <option value="{{ $type->value }}" @selected(($filters['type'] ?? null) === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3 col-lg-3">
                <label class="form-label" for="category">{{ __('ui.transactions.category') }}</label>
                <select class="form-select" id="category" name="category">
                    <option value="">{{ __('ui.transactions.all_categories') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) ($filters['category'] ?? 0) === $category->id)>
                            {{ $category->icon }} {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3 col-lg-3">
                <label class="form-label" for="q">{{ __('ui.common.search') }}</label>
                <input type="search" class="form-control" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('ui.transactions.search_placeholder') }}">
            </div>

            <div class="col-12 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-dawra flex-fill">
                    <i class="bi bi-funnel"></i>
                    <span class="d-lg-none ms-1">{{ __('ui.common.filter') }}</span>
                </button>
                <a href="{{ route('transactions.index') }}" class="btn btn-dawra-outline" title="{{ __('ui.common.reset') }}">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </div>
    </form>

    <div class="dawra-card tight">
        @if ($transactions->isEmpty())
            <div class="empty-state">
                <div class="empty-icon"><i class="bi bi-receipt"></i></div>
                <h3>{{ __('ui.transactions.empty_title') }}</h3>
                <p>{{ __('ui.transactions.empty_body') }}</p>
                <a href="{{ route('transactions.create') }}" class="btn btn-dawra btn-sm">{{ __('ui.transactions.add') }}</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="dawra-table">
                    <thead>
                        <tr>
                            <th>{{ __('ui.common.description') }}</th>
                            <th>{{ __('ui.common.category') }}</th>
                            <th>{{ __('ui.common.date') }}</th>
                            <th class="text-end">{{ __('ui.common.amount') }}</th>
                            <th class="text-end">{{ __('ui.common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $transaction)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="icon-chip" style="width:38px;height:38px;border-radius:11px;font-size:.9rem;background:{{ $transaction->category?->color ?? '#94A3B8' }}1a;color:{{ $transaction->category?->color ?? '#94A3B8' }};">
                                            {{ $transaction->category?->icon ?? '✨' }}
                                        </span>
                                        <div>
                                            <div class="cell-main">{{ $transaction->description ?: ($transaction->category?->name ?? __('ui.categories.other')) }}</div>
                                            <div class="cell-sub">
                                                <i class="bi {{ $transaction->payment_method->icon() }}"></i>
                                                {{ $transaction->payment_method->label() }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $transaction->category?->name ?? __('ui.categories.other') }}</td>
                                <td>{{ $transaction->transaction_date->locale(app()->getLocale())->translatedFormat('j M Y') }}</td>
                                <td class="text-end">
                                    <span class="amount {{ $transaction->type->value === 'income' ? 'income' : 'expense' }}">
                                        {{ $transaction->type->sign() }} {{ money($transaction->amount) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-ghost btn-sm" title="{{ __('ui.common.edit') }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" onsubmit="return confirm('{{ __('ui.transactions.delete_confirm') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-ghost btn-sm text-coral" title="{{ __('ui.common.delete') }}">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
@endsection
