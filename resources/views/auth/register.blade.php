@extends('layouts.guest')

@section('title', __('ui.auth.register_title'))

@section('content')
    <h2>{{ __('ui.auth.register_title') }}</h2>
    <p class="auth-sub">{{ __('ui.auth.register_sub') }}</p>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label class="form-label" for="name">{{ __('ui.auth.name') }}</label>
            <input
                type="text"
                class="form-control @error('name') is-invalid @enderror"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="email">{{ __('ui.auth.email') }}</label>
            <input
                type="email"
                class="form-control @error('email') is-invalid @enderror"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="university">{{ __('ui.auth.university') }} <span class="text-muted-dawra fw-400">({{ __('ui.common.optional') }})</span></label>
            <input
                type="text"
                class="form-control @error('university') is-invalid @enderror"
                id="university"
                name="university"
                value="{{ old('university') }}"
                autocomplete="organization"
            >
            @error('university')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">{{ __('ui.auth.password') }}</label>
            <input
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                id="password"
                name="password"
                required
                autocomplete="new-password"
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label" for="password_confirmation">{{ __('ui.auth.confirm_password') }}</label>
            <input
                type="password"
                class="form-control"
                id="password_confirmation"
                name="password_confirmation"
                required
                autocomplete="new-password"
            >
        </div>

        <button type="submit" class="btn btn-dawra btn-lg w-100">{{ __('ui.auth.register') }}</button>
    </form>

    <p class="text-center fs-14 mt-4 mb-0">
        {{ __('ui.auth.have_account') }}
        <a href="{{ route('login') }}" class="fw-700">{{ __('ui.auth.login') }}</a>
    </p>
@endsection
