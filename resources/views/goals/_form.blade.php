@php
    $isEdit = $goal->exists;
@endphp

<div class="row g-3">
    <div class="col-lg-8">
        <form
            method="POST"
            action="{{ $isEdit ? route('goals.update', $goal) : route('goals.store') }}"
            class="card border-0 shadow-sm rounded-4"
            novalidate
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="card-body p-4">
                <div class="mb-4">
                    <label class="form-label" for="name">{{ __('ui.goals.name') }}</label>
                    <input
                        type="text"
                        class="form-control form-control-lg @error('name') is-invalid @enderror"
                        id="name"
                        name="name"
                        value="{{ old('name', $goal->name) }}"
                        maxlength="100"
                        placeholder="{{ __('ui.goals.name_placeholder') }}"
                        required
                        autofocus
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="target_amount">{{ __('ui.goals.target') }}</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">{{ __('ui.common.egp') }}</span>
                            <input
                                type="number"
                                class="form-control @error('target_amount') is-invalid @enderror"
                                id="target_amount"
                                name="target_amount"
                                value="{{ old('target_amount', $goal->target_amount) }}"
                                min="1"
                                max="1000000"
                                step="1"
                                required
                            >
                            @error('target_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="deadline">{{ __('ui.goals.deadline') }}</label>
                        <input
                            type="date"
                            class="form-control form-control-lg @error('deadline') is-invalid @enderror"
                            id="deadline"
                            name="deadline"
                            value="{{ old('deadline', $goal->deadline?->toDateString()) }}"
                            min="{{ now()->toDateString() }}"
                        >
                        @error('deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">{{ __('ui.goals.deadline_hint') }}</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="icon">{{ __('ui.goals.icon') }}</label>
                        <input
                            type="text"
                            class="form-control form-control-lg @error('icon') is-invalid @enderror"
                            id="icon"
                            name="icon"
                            value="{{ old('icon', $goal->icon ?? '🎯') }}"
                            maxlength="16"
                        >
                        @error('icon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="color">{{ __('ui.goals.color') }}</label>
                        <input
                            type="color"
                            class="form-control form-control-color form-control-lg w-100 @error('color') is-invalid @enderror"
                            id="color"
                            name="color"
                            value="{{ old('color', $goal->color ?? '#0E7A5F') }}"
                        >
                        @error('color')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-dawra btn-lg">
                        <i class="bi bi-check2 me-1"></i>
                        {{ $isEdit ? __('ui.goals.update') : __('ui.goals.save') }}
                    </button>
                    <a href="{{ $isEdit ? route('goals.show', $goal) : route('goals.index') }}" class="btn btn-outline-secondary btn-lg rounded-pill">
                        {{ __('ui.common.cancel') }}
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 bg-body-tertiary rounded-4 h-100">
            <div class="card-body p-4">
                <div class="eyebrow">{{ __('ui.goals.title') }}</div>
                <h2 class="h5 mt-2">{{ __('ui.goals.create_sub') }}</h2>
                <p class="text-body-secondary fs-14 mb-0">{{ __('ui.goals.hero_sub') }}</p>

                <hr>

                <div class="d-flex align-items-start gap-2 fs-14 text-body-secondary">
                    <i class="bi bi-lightbulb text-warning mt-1"></i>
                    <span>{{ __('ui.assistant.disclaimer') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
