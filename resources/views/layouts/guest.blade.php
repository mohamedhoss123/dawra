@php
    $locale = app()->getLocale();
    $isRtl = $locale === 'ar';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B2B23">
    <title>@yield('title') · {{ __('ui.app.name') }}</title>
    <meta name="description" content="{{ __('ui.app.description') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('vendor/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset($isRtl ? 'vendor/bootstrap/bootstrap.rtl.min.css' : 'vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dawra.css') }}">
</head>
<body class="dawra-auth">
<div class="auth-shell">
    <aside class="auth-brand">
        <a href="{{ route('home') }}" class="text-white text-decoration-none fw-800" style="font-size:1.8rem;letter-spacing:-.04em;">
            {{ __('ui.app.name') }}<span style="color:var(--dawra-lime);">.</span>
        </a>

        <div class="auth-brand-copy">
            <div class="eyebrow">{{ __('ui.home.eyebrow') }}</div>
            <h1>{{ __('ui.home.hero_title_1') }}<br>{{ __('ui.home.hero_title_2') }}</h1>
            <p>{{ __('ui.app.description') }}</p>

            <div class="auth-quote">
                <p>{{ __('ui.auth.quote') }}</p>
                <span>{{ __('ui.auth.quote_author') }}</span>
            </div>
        </div>

        <div class="auth-brand-footer">
            <div class="stat">
                <strong>{{ __('ui.auth.stat_safe') }}</strong>
                <span>{{ __('ui.auth.stat_students') }}</span>
            </div>
            <div class="stat">
                <strong>EGP</strong>
                <span>{{ __('ui.auth.stat_currency') }}</span>
            </div>
            <div class="stat">
                <strong>AR / EN</strong>
                <span>{{ __('ui.auth.stat_bilingual') }}</span>
            </div>
        </div>
    </aside>

    <section class="auth-panel">
        <div class="auth-panel-top">
            <a href="{{ route('home') }}" class="back-home">
                <i class="bi bi-arrow-{{ $isRtl ? 'right' : 'left' }}"></i>
                {{ __('ui.auth.back_home') }}
            </a>

            <div class="lang-switch" role="group" aria-label="{{ __('ui.common.language') }}">
                <a href="{{ route('locale', 'en') }}" class="{{ $locale === 'en' ? 'active' : '' }}">EN</a>
                <a href="{{ route('locale', 'ar') }}" class="{{ $locale === 'ar' ? 'active' : '' }}">ع</a>
            </div>
        </div>

        <div class="auth-form-wrap">
            @include('partials.flash')
            @yield('content')
        </div>

        <div class="text-center mt-4">
            <span class="fs-13 text-muted-dawra">{{ __('ui.auth.secure') }}</span>
        </div>
    </section>
</div>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
