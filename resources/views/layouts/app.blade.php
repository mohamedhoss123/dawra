<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B2B23">
    <title>@yield('title', __('ui.nav.dashboard')) · {{ __('ui.app.name') }}</title>
    <meta name="description" content="{{ __('ui.app.description') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('vendor/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset(app()->getLocale() === 'ar' ? 'vendor/bootstrap/bootstrap.rtl.min.css' : 'vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dawra.css') }}">
    <link rel="stylesheet" href="{{ asset('css/assistant.css') }}">
</head>
<body class="dawra-app">
<div class="app-shell">
    @include('partials.sidebar')

    <div class="sidebar-backdrop" data-sidebar-close></div>

    <div class="app-main">
        @include('partials.topbar')

        <main class="app-content">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>

@include('partials.assistant')

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
<script src="{{ asset('js/dawra.js') }}"></script>
@stack('scripts')
</body>
</html>
