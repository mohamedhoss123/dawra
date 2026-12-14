    <div class="page-head">
        <div>
            <h1>{{ $bill->exists ? __('ui.bills.edit_title') : __('ui.bills.create_title') }}</h1>
            <p>{{ $bill->exists ? __('ui.bills.subtitle') : __('ui.bills.create_sub') }}</p>
        </div>

        <div class="page-head-actions">
            <a href="{{ route('bills.index') }}" class="btn btn-dawra-outline">
                <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} me-1"></i>
                {{ __('ui.common.back') }}
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <form
                method="POST"
                action="{{ $bill->exists ? route('bills.update', $bill) : route('bills.store') }}"
                class="card border-0 shadow-sm rounded-4"
                novalidate
            >
                @csrf
                @if ($bill->exists)
                    @method('PUT')
                @endif

                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="form-label" for="name">{{ __('ui.bills.name') }}</label>
                        <input
                            type="text"
                            class="form-control form-control-lg @error('name') is-invalid @enderror"
                            id="name"
                            name="name"
                            value="{{ old('name', $bill->name) }}"
                            maxlength="100"
                            placeholder="{{ __('ui.bills.name_placeholder') }}"
                            required
                            autofocus
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="amount">{{ __('ui.bills.amount') }}</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">{{ __('ui.common.egp') }}</span>
                                <input
                                    type="number"
                                    class="form-control @error('amount') is-invalid @enderror"
                                    id="amount"
                                    name="amount"
                                    value="{{ old('amount', $bill->amount) }}"
                                    min="0.01"
                                    max="1000000"
                                    step="0.01"
                                    required
                                >
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="due_date">{{ __('ui.bills.due_date') }}</label>
                            <input
                                type="date"
                                class="form-control form-control-lg @error('due_date') is-invalid @enderror"
                                id="due_date"
                                name="due_date"
                                value="{{ old('due_date', $bill->due_date?->toDateString()) }}"
                                required
                            >
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="category_id">{{ __('ui.bills.category') }} <span class="text-body-secondary fw-normal">({{ __('ui.common.optional') }})</span></label>
                            <select class="form-select form-select-lg @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                                <option value="">{{ __('ui.transactions.choose_category') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((int) old('category_id', $bill->category_id) === $category->id)>
                                        {{ $category->icon }} {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="recurrence">{{ __('ui.bills.recurrence') }}</label>
                            <select class="form-select form-select-lg @error('recurrence') is-invalid @enderror" id="recurrence" name="recurrence" required>
                                @foreach (\App\Enums\Recurrence::cases() as $recurrence)
                                    <option value="{{ $recurrence->value }}" @selected(old('recurrence', $bill->recurrence?->value ?? 'none') === $recurrence->value)>
                                        {{ $recurrence->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('recurrence')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="notes">{{ __('ui.bills.notes') }} <span class="text-body-secondary fw-normal">({{ __('ui.common.optional') }})</span></label>
                            <input
                                type="text"
                                class="form-control @error('notes') is-invalid @enderror"
                                id="notes"
                                name="notes"
                                value="{{ old('notes', $bill->notes) }}"
                                maxlength="255"
                            >
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-dawra btn-lg">
                            <i class="bi bi-check2 me-1"></i>
                            {{ $bill->exists ? __('ui.bills.update') : __('ui.bills.save') }}
                        </button>
                        <a href="{{ route('bills.index') }}" class="btn btn-outline-secondary btn-lg rounded-pill">{{ __('ui.common.cancel') }}</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 bg-body-tertiary rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="eyebrow">{{ __('ui.bills.title') }}</div>
                    <h2 class="h5 mt-2">{{ __('ui.bills.create_sub') }}</h2>
                    <hr>
                    <ul class="list-unstyled fs-14 text-body-secondary mb-0 d-grid gap-2">
                        <li><i class="bi bi-check2-circle text-success me-1"></i> {{ __('ui.bills.recurring') }}</li>
                        <li><i class="bi bi-check2-circle text-success me-1"></i> {{ __('ui.notifications.bill_due_title') }}</li>
                        <li><i class="bi bi-check2-circle text-success me-1"></i> {{ __('ui.bills.mark_paid') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
