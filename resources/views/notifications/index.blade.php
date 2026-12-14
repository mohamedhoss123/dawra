@extends('layouts.app')

@section('title', __('ui.notifications.title'))

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ __('ui.notifications.title') }}</h1>
            <p>{{ __('ui.notifications.subtitle') }}</p>
        </div>

        <div class="page-head-actions">
            @if ($notifications->whereNull('read_at')->isNotEmpty())
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="btn btn-dawra-outline">
                        <i class="bi bi-check2-all me-1"></i>
                        {{ __('ui.notifications.mark_all_read') }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if ($notifications->isEmpty())
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="empty-state">
                    <div class="empty-icon"><i class="bi bi-bell"></i></div>
                    <h3>{{ __('ui.notifications.empty_title') }}</h3>
                    <p>{{ __('ui.notifications.empty_body') }}</p>
                </div>
            </div>
        </div>
    @else
        @foreach ($notifications as $notification)
            @php
                $data = $notification->data;
                $isUnread = $notification->read_at === null;
                $tone = $data['tone'] ?? 'info';
            @endphp

            <div class="card border-0 shadow-sm rounded-4 mb-2 {{ $isUnread ? 'border-start border-4 border-success' : '' }}">
                <div class="card-body d-flex align-items-start gap-3">
                    <span class="icon-chip {{ $tone === 'danger' ? 'coral' : ($tone === 'warning' ? 'amber' : '') }}">
                        <i class="bi {{ $data['icon'] ?? 'bi-bell' }}"></i>
                    </span>

                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="fw-bold">{{ $data['title'] ?? __('ui.notifications.title') }}</span>
                            @if ($isUnread)
                                <span class="badge rounded-pill text-bg-success">{{ __('ui.notifications.unread') }}</span>
                            @endif
                        </div>
                        <p class="mb-1 fs-14 text-body-secondary">{{ $data['body'] ?? '' }}</p>
                        <span class="fs-13 text-body-secondary">
                            <i class="bi bi-clock me-1"></i>
                            {{ $notification->created_at->locale(app()->getLocale())->diffForHumans() }}
                        </span>
                    </div>

                    <div class="flex-shrink-0">
                        @if ($isUnread)
                            <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success rounded-pill">
                                    {{ __('ui.notifications.view') }}
                                </button>
                            </form>
                        @elseif (! empty($data['url']))
                            <a href="{{ $data['url'] }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                                {{ __('ui.notifications.view') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach

        <div class="mt-3">
            {{ $notifications->links() }}
        </div>
    @endif
@endsection
