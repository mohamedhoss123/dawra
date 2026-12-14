@php
    $user = auth()->user();
    $unread = $user->unreadNotifications()->count();
    $locale = app()->getLocale();
@endphp

<header class="topbar">
    <button type="button" class="mobile-menu-btn" data-sidebar-toggle aria-label="{{ __('ui.nav.menu') }}">
        <i class="bi bi-list fs-4"></i>
    </button>

    <div class="min-w-0">
        <h1 class="topbar-title">@yield('title', __('ui.nav.dashboard'))</h1>
        <div class="topbar-date">{{ now()->locale($locale)->translatedFormat($locale === 'ar' ? 'l، j F Y' : 'l, j F Y') }}</div>
    </div>

    <div class="topbar-actions">
        <div class="lang-switch" role="group" aria-label="{{ __('ui.common.language') }}">
            <a href="{{ route('locale', 'en') }}" class="{{ $locale === 'en' ? 'active' : '' }}">EN</a>
            <a href="{{ route('locale', 'ar') }}" class="{{ $locale === 'ar' ? 'active' : '' }}">ع</a>
        </div>

        <a href="{{ route('notifications.index') }}" class="topbar-icon-btn" aria-label="{{ __('ui.nav.notifications') }}">
            <i class="bi bi-bell"></i>
            @if ($unread > 0)
                <span class="dot"></span>
            @endif
        </a>

        <a href="{{ route('settings.edit') }}" class="avatar avatar-sm" aria-label="{{ __('ui.nav.settings') }}">
            {{ $user->initials }}
        </a>
    </div>
</header>
