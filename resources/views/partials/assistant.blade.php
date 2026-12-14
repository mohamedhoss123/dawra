@auth
    <button type="button" class="assistant-fab" id="assistantFab" aria-expanded="false" aria-controls="assistantPanel">
        <i class="bi bi-stars"></i>
        <span class="assistant-fab-label">{{ __('ui.assistant.open') }}</span>
    </button>

    <section class="assistant-panel" id="assistantPanel" aria-label="{{ __('ui.assistant.title') }}" hidden>
        <header class="assistant-head">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <span class="assistant-avatar"><i class="bi bi-stars"></i></span>
                <div class="min-w-0">
                    <div class="assistant-title">{{ __('ui.assistant.title') }}</div>
                    <div class="assistant-sub">{{ __('ui.assistant.subtitle') }}</div>
                </div>
            </div>
            <button type="button" class="btn-ghost" id="assistantClose" aria-label="{{ __('ui.common.close') }}">
                <i class="bi bi-x-lg"></i>
            </button>
        </header>

        <div class="assistant-body" id="assistantBody" aria-live="polite">
            <div class="assistant-msg bot">{{ __('ui.assistant.greeting', ['name' => auth()->user()->name]) }}</div>

            <div class="assistant-quick">
                <button type="button" class="assistant-chip" data-question="{{ __('ui.assistant.quick_safe') }}">{{ __('ui.assistant.quick_safe') }}</button>
                <button type="button" class="assistant-chip" data-question="{{ __('ui.assistant.quick_food') }}">{{ __('ui.assistant.quick_food') }}</button>
                <button type="button" class="assistant-chip" data-question="{{ __('ui.assistant.quick_goal') }}">{{ __('ui.assistant.quick_goal') }}</button>
                <button type="button" class="assistant-chip" data-question="{{ __('ui.assistant.quick_bills') }}">{{ __('ui.assistant.quick_bills') }}</button>
                <button type="button" class="assistant-chip" data-question="{{ __('ui.assistant.quick_afford') }}">{{ __('ui.assistant.quick_afford') }}</button>
            </div>
        </div>

        <form class="assistant-form" id="assistantForm" autocomplete="off">
            <input
                type="text"
                class="form-control"
                id="assistantInput"
                maxlength="300"
                placeholder="{{ __('ui.assistant.placeholder') }}"
                aria-label="{{ __('ui.assistant.placeholder') }}"
                required
            >
            <button type="submit" class="btn btn-dawra btn-icon" aria-label="{{ __('ui.assistant.send') }}">
                <i class="bi bi-send"></i>
            </button>
        </form>

        <div class="assistant-foot">
            <i class="bi bi-shield-check"></i>
            {{ __('ui.assistant.disclaimer') }}
        </div>
    </section>

    <div
        id="assistantConfig"
        hidden
        data-endpoint="{{ route('assistant.ask') }}"
        data-error="{{ __('ui.assistant.error') }}"
        data-empty="{{ __('ui.assistant.empty_message') }}"
        data-thinking="{{ __('ui.assistant.thinking') }}"
    ></div>
@endauth
