@php
    $user = auth()->user();
    $overdueBills = $user->bills()->pending()->whereDate('due_date', '<', today())->count();
    $unread = $user->unreadNotifications()->count();
@endphp

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="text-white text-decoration-none fw-800" style="font-size:1.55rem;letter-spacing:-.04em;">
            {{ __('ui.app.name') }}<span class="text-lime" style="color:var(--dawra-lime);">.</span>
        </a>
        <button type="button" class="btn-ghost d-lg-none text-white" data-sidebar-close aria-label="{{ __('ui.common.close') }}">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <nav class="sidebar-nav" aria-label="{{ __('ui.nav.menu') }}">
        <div class="sidebar-label">{{ __('ui.nav.main') }}</div>

        <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-grid-1x2"></i>
            <span>{{ __('ui.nav.dashboard') }}</span>
        </a>

        <a class="sidebar-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
            <i class="bi bi-arrow-left-right"></i>
            <span>{{ __('ui.nav.transactions') }}</span>
        </a>

        <div class="sidebar-label">{{ __('ui.nav.plan') }}</div>

        <a class="sidebar-link {{ request()->routeIs('budgets.*') ? 'active' : '' }}" href="{{ route('budgets.index') }}">
            <i class="bi bi-pie-chart"></i>
            <span>{{ __('ui.nav.budgets') }}</span>
        </a>

        <a class="sidebar-link {{ request()->routeIs('goals.*') ? 'active' : '' }}" href="{{ route('goals.index') }}">
            <i class="bi bi-bullseye"></i>
            <span>{{ __('ui.nav.goals') }}</span>
        </a>

        <a class="sidebar-link {{ request()->routeIs('bills.*') ? 'active' : '' }}" href="{{ route('bills.index') }}">
            <i class="bi bi-receipt"></i>
            <span>{{ __('ui.nav.bills') }}</span>
            @if ($overdueBills > 0)
                <span class="badge">{{ $overdueBills }}</span>
            @endif
        </a>

        <div class="sidebar-label">{{ __('ui.nav.tools') }}</div>

        <a class="sidebar-link {{ request()->routeIs('insights.*') ? 'active' : '' }}" href="{{ route('insights.index') }}">
            <i class="bi bi-graph-up-arrow"></i>
            <span>{{ __('ui.nav.insights') }}</span>
        </a>

        <a class="sidebar-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">
            <i class="bi bi-bell"></i>
            <span>{{ __('ui.nav.notifications') }}</span>
            @if ($unread > 0)
                <span class="badge">{{ $unread }}</span>
            @endif
        </a>

        <a class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.edit') }}">
            <i class="bi bi-gear"></i>
            <span>{{ __('ui.nav.settings') }}</span>
        </a>
    </nav>

    <div class="sidebar-tip">
        <div class="tip-icon"><i class="bi bi-stars"></i></div>
        <strong>{{ __('ui.assistant.title') }}</strong>
        {{ __('ui.assistant.subtitle') }}
    </div>

    <div class="sidebar-user">
        <span class="avatar">{{ $user->initials }}</span>
        <div class="user-copy">
            <div class="user-name">{{ $user->name }}</div>
            <div class="user-role">{{ $user->university ?: __('ui.nav.student') }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn" title="{{ __('ui.nav.logout') }}" aria-label="{{ __('ui.nav.logout') }}">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
    </div>
</aside>
