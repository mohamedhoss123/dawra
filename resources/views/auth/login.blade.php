@extends('layouts.guest')

@section('title', __('ui.auth.login_title'))

@section('content')
    <h2>{{ __('ui.auth.login_title') }}</h2>
    <p class="auth-sub">{{ __('ui.auth.login_sub') }}</p>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label class="form-label" for="email">{{ __('ui.auth.email') }}</label>
            <input
                type="email"
                class="form-control @error('email') is-invalid @enderror"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label class="form-label" for="password">{{ __('ui.auth.password') }}</label>
            </div>
            <input
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                id="password"
                name="password"
                required
                autocomplete="current-password"
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
            <label class="form-check-label fs-14" for="remember">{{ __('ui.auth.remember') }}</label>
        </div>

        <button type="submit" class="btn btn-dawra btn-lg w-100">{{ __('ui.auth.login') }}</button>
    </form>

    @if (config('dawra.demo_enabled'))
        <div class="auth-divider">{{ __('ui.nav.demo') }}</div>

        <form method="POST" action="{{ route('demo.login') }}">
            @csrf
            <button type="submit" class="demo-btn">
                <i class="bi bi-stars me-1"></i>
                {{ __('ui.auth.demo_button') }}
            </button>
            <p class="text-center fs-13 text-muted-dawra mt-2 mb-0">{{ __('ui.auth.demo_hint') }}</p>
        </form>
    @endif

    <p class="text-center fs-14 mt-4 mb-0">
        {{ __('ui.auth.no_account') }}
        <a href="{{ route('register') }}" class="fw-700">{{ __('ui.auth.create_one') }}</a>
    </p>
@endsection
