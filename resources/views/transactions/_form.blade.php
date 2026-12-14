    <div class="page-head">
        <div>
            <h1>{{ $transaction->exists ? __('ui.transactions.edit_title') : __('ui.transactions.create_title') }}</h1>
            <p>{{ $transaction->exists ? __('ui.transactions.edit_sub') : __('ui.transactions.create_sub') }}</p>
        </div>

        <div class="page-head-actions">
            <a href="{{ route('transactions.index') }}" class="btn btn-dawra-outline">
                <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} me-1"></i>
                {{ __('ui.common.back') }}
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <form
                method="POST"
                action="{{ $transaction->exists ? route('transactions.update', $transaction) : route('transactions.store') }}"
                class="form-card"
                novalidate
            >
                @csrf
                @if ($transaction->exists)
                    @method('PUT')
                @endif

                <div class="form-section-title">{{ __('ui.transactions.type') }}</div>
                <div class="form-section-sub">{{ __('ui.transactions.type_hint') }}</div>

                @php($currentType = old('type', $transaction->type?->value ?? 'expense'))
                <div class="segmented {{ $currentType === 'income' ? 'income' : 'expense' }} mb-4">
                    <input type="radio" name="type" id="type-expense" value="expense" @checked($currentType === 'expense')>
                    <label for="type-expense"><i class="bi bi-arrow-up-right me-1"></i>{{ __('ui.transactions.expense') }}</label>

                    <input type="radio" name="type" id="type-income" value="income" @checked($currentType === 'income')>
                    <label for="type-income"><i class="bi bi-arrow-down-left me-1"></i>{{ __('ui.transactions.income') }}</label>
                </div>

                <div class="mb-4">
                    <label class="form-label" for="amount">{{ __('ui.transactions.amount') }}</label>
                    <div class="amount-input">
                        <span class="currency">{{ __('ui.common.egp') }}</span>
                        <input
                            type="number"
                            class="form-control @error('amount') is-invalid @enderror"
                            id="amount"
                            name="amount"
                            value="{{ old('amount', $transaction->amount) }}"
                            min="0.01"
                            max="1000000"
                            step="0.01"
                            inputmode="decimal"
                            required
                            autofocus
                        >
                    </div>
                    @error('amount')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="category_id">{{ __('ui.transactions.category') }}</label>
                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">{{ __('ui.transactions.choose_category') }}</option>
                            @foreach (['expense' => $categories['expense'], 'income' => $categories['income']] as $group => $options)
                                <optgroup label="{{ __('ui.transactions.'.$group) }}">
                                    @foreach ($options as $category)
                                        <option
                                            value="{{ $category->id }}"
                                            data-type="{{ $category->type->value }}"
                                            data-slug="{{ $category->slug }}"
                                            @selected((int) old('category_id', $transaction->category_id) === $category->id)
                                        >
                                            {{ $category->icon }} {{ $category->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text" id="categorySuggestion"></div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="transaction_date">{{ __('ui.transactions.date') }}</label>
                        <input
                            type="date"
                            class="form-control @error('transaction_date') is-invalid @enderror"
                            id="transaction_date"
                            name="transaction_date"
                            value="{{ old('transaction_date', $transaction->transaction_date?->toDateString() ?? now()->toDateString()) }}"
                            max="{{ now()->toDateString() }}"
                            required
                        >
                        @error('transaction_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="payment_method">{{ __('ui.transactions.payment_method') }}</label>
                        <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                            @foreach (\App\Enums\PaymentMethod::cases() as $method)
                                <option value="{{ $method->value }}" @selected(old('payment_method', $transaction->payment_method?->value ?? 'cash') === $method->value)>
                                    {{ $method->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="description">{{ __('ui.transactions.description') }} <span class="text-muted-dawra fw-400">({{ __('ui.common.optional') }})</span></label>
                        <input
                            type="text"
                            class="form-control @error('description') is-invalid @enderror"
                            id="description"
                            name="description"
                            value="{{ old('description', $transaction->description) }}"
                            maxlength="150"
                            placeholder="{{ __('ui.transactions.description_placeholder') }}"
                        >
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-dawra">
                        <i class="bi bi-check2 me-1"></i>
                        {{ __('ui.transactions.save') }}
                    </button>
                    <a href="{{ route('transactions.index') }}" class="btn btn-dawra-outline">{{ __('ui.common.cancel') }}</a>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="dawra-card sand h-100">
                <div class="eyebrow">{{ __('ui.assistant.title') }}</div>
                <h2 class="h5 mt-2">{{ __('ui.assistant.subtitle') }}</h2>
                <p class="fs-14 mb-0">{{ __('ui.home.feature_coach_body') }}</p>
                <div class="divider"></div>
                <p class="fs-13 mb-0 text-muted-dawra">
                    <i class="bi bi-shield-check me-1"></i>
                    {{ __('ui.assistant.disclaimer') }}
                </p>
            </div>
        </div>
    </div>
@push('scripts')
    <script>
        (function () {
            const select = document.getElementById('category_id');
            const radios = document.querySelectorAll('input[name="type"]');
            if (!select || !radios.length) return;

            function filterCategories() {
                const type = document.querySelector('input[name="type"]:checked')?.value ?? 'expense';
                let firstVisible = null;

                Array.from(select.querySelectorAll('option[data-type]')).forEach(function (option) {
                    const matches = option.dataset.type === type;
                    option.hidden = !matches;
                    option.disabled = !matches;
                    if (matches && firstVisible === null) firstVisible = option;
                });

                Array.from(select.querySelectorAll('optgroup')).forEach(function (group) {
                    const hasVisible = Array.from(group.querySelectorAll('option')).some(function (option) { return !option.disabled; });
                    group.hidden = !hasVisible;
                });

                const selected = select.options[select.selectedIndex];
                if (!selected || selected.disabled) {
                    select.value = '';
                }
            }

            radios.forEach(function (radio) {
                radio.addEventListener('change', function () {
                    const segmented = document.querySelector('.segmented');
                    segmented.classList.toggle('income', this.value === 'income');
                    segmented.classList.toggle('expense', this.value === 'expense');
                    filterCategories();
                });
            });

            filterCategories();
        })();

        // Suggest a category from the description (simple, deterministic).
        (function () {
            const description = document.getElementById('description');
            const category = document.getElementById('category_id');
            const hint = document.getElementById('categorySuggestion');

            if (!description || !category || !hint) return;

            const keywords = {
                food: ['food', 'eat', 'lunch', 'dinner', 'breakfast', 'coffee', 'grocery', 'restaurant', 'طعام', 'أكل', 'اكل', 'غداء', 'عشاء', 'فطار', 'قهوة', 'مطعم'],
                transport: ['metro', 'uber', 'bus', 'taxi', 'transport', 'ride', 'مواصلات', 'مترو', 'أوبر', 'اوبر', 'أتوبيس', 'اتوبيس', 'تاكسي'],
                fun: ['fun', 'cinema', 'outing', 'game', 'entertainment', 'ترفيه', 'سينما', 'خروج', 'لعب'],
                shopping: ['shopping', 'clothes', 'shoes', 'تسوق', 'ملابس', 'جزمة'],
                bills: ['internet', 'mobile', 'electricity', 'bill', 'إنترنت', 'انترنت', 'موبايل', 'كهرباء', 'فاتورة'],
                subscriptions: ['spotify', 'netflix', 'subscription', 'اشتراك', 'سبوتيفاي', 'نتفليكس'],
                education: ['course', 'book', 'printing', 'education', 'كورس', 'كتاب', 'طباعة', 'تعليم'],
                health: ['pharmacy', 'doctor', 'medicine', 'health', 'صيدلية', 'دكتور', 'دواء', 'صحة'],
                housing: ['rent', 'housing', 'سكن', 'إيجار', 'ايجار'],
            };

            description.addEventListener('input', function () {
                const text = this.value.toLowerCase().trim();
                hint.textContent = '';

                if (text.length < 3 || category.value !== '') return;

                for (const [slug, words] of Object.entries(keywords)) {
                    if (!words.some((word) => text.includes(word))) continue;

                    const option = category.querySelector('option[data-slug="' + slug + '"]');

                    if (!option || option.disabled) return;

                    category.value = option.value;
                    hint.textContent = @json(__('ui.transactions.suggested')) + ': ' + option.textContent.trim();
                    return;
                }
            });

            category.addEventListener('change', function () {
                hint.textContent = '';
            });
        })();
    </script>
@endpush
