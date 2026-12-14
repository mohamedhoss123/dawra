@extends('layouts.app')

@section('title', __('ui.settings.title'))

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ __('ui.settings.title') }}</h1>
            <p>{{ __('ui.settings.subtitle') }}</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-1">{{ __('ui.settings.profile_title') }}</h2>
                    <p class="fs-13 text-body-secondary">{{ __('ui.settings.profile_sub') }}</p>

                    <form method="POST" action="{{ route('settings.profile') }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="name">{{ __('ui.settings.name') }}</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="email">{{ __('ui.settings.email') }}</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="university">{{ __('ui.settings.university') }}</label>
                                <input type="text" class="form-control @error('university') is-invalid @enderror" id="university" name="university" value="{{ old('university', $user->university) }}">
                                @error('university')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="monthly_income">{{ __('ui.settings.monthly_income') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ __('ui.common.egp') }}</span>
                                    <input type="number" class="form-control @error('monthly_income') is-invalid @enderror" id="monthly_income" name="monthly_income" value="{{ old('monthly_income', (float) $user->monthly_income) }}" min="0" max="1000000" step="50" required>
                                    @error('monthly_income')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="locale">{{ __('ui.settings.language') }}</label>
                                <select class="form-select" id="locale" name="locale" required>
                                    <option value="en" @selected(old('locale', $user->locale) === 'en')>{{ __('ui.common.english') }}</option>
                                    <option value="ar" @selected(old('locale', $user->locale) === 'ar')>{{ __('ui.common.arabic') }}</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dawra mt-4">
                            <i class="bi bi-check2 me-1"></i>
                            {{ __('ui.settings.save_profile') }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h2 class="h6 fw-bold mb-1">{{ __('ui.settings.password_title') }}</h2>
                    <p class="fs-13 text-body-secondary">{{ __('ui.settings.password_sub') }}</p>

                    <form method="POST" action="{{ route('settings.password') }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="current_password">{{ __('ui.settings.current_password') }}</label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required autocomplete="current-password">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="password">{{ __('ui.settings.new_password') }}</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="new-password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="password_confirmation">{{ __('ui.settings.confirm_password') }}</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dawra mt-4">
                            <i class="bi bi-shield-lock me-1"></i>
                            {{ __('ui.settings.save_password') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 bg-body-tertiary rounded-4 mb-3">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3">
                        <span class="avatar avatar-lg">{{ $user->initials }}</span>
                        <div class="min-w-0">
                            <div class="fw-bold text-truncate">{{ $user->name }}</div>
                            <div class="fs-13 text-body-secondary text-truncate">{{ $user->email }}</div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-grid gap-2 fs-14">
                        <div class="d-flex justify-content-between">
                            <span class="text-body-secondary">{{ __('ui.settings.university') }}</span>
                            <span class="fw-semibold">{{ $user->university ?: '—' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-body-secondary">{{ __('ui.settings.monthly_income') }}</span>
                            <span class="fw-semibold">{{ money($user->monthly_income) }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-body-secondary">{{ __('ui.common.language') }}</span>
                            <span class="fw-semibold">{{ $user->locale === 'ar' ? __('ui.common.arabic') : __('ui.common.english') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-body-secondary">{{ __('ui.settings.member_since_label') }}</span>
                            <span class="fw-semibold">{{ $user->created_at->locale(app()->getLocale())->translatedFormat('M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if (config('dawra.demo_enabled') && $user->email === config('dawra.demo_email'))
                <div class="card border-0 rounded-4" style="background: var(--dawra-lime);">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 fw-bold mb-1">
                            <i class="bi bi-stars"></i>
                            {{ __('ui.settings.demo_title') }}
                        </div>
                        <p class="fs-14 mb-0">{{ __('ui.settings.demo_body') }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
