(function () {
    'use strict';

    // Sidebar (mobile)
    document.querySelectorAll('[data-sidebar-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            document.body.classList.add('sidebar-open');
        });
    });

    document.querySelectorAll('[data-sidebar-close]').forEach(function (element) {
        element.addEventListener('click', function () {
            document.body.classList.remove('sidebar-open');
        });
    });

    // Dawra Assistant
    const fab = document.getElementById('assistantFab');
    const panel = document.getElementById('assistantPanel');
    const closeButton = document.getElementById('assistantClose');
    const form = document.getElementById('assistantForm');
    const input = document.getElementById('assistantInput');
    const messages = document.getElementById('assistantBody');
    const config = document.getElementById('assistantConfig');

    if (!fab || !panel || !closeButton || !form || !input || !messages || !config) {
        return;
    }

    const endpoint = config.dataset.endpoint;
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    function openPanel() {
        panel.hidden = false;
        fab.setAttribute('aria-expanded', 'true');
        input.focus();
    }

    function closePanel() {
        panel.hidden = true;
        fab.setAttribute('aria-expanded', 'false');
    }

    fab.addEventListener('click', openPanel);
    closeButton.addEventListener('click', closePanel);

    if (window.location.hash === '#assistant') {
        openPanel();
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !panel.hidden) {
            closePanel();
        }
    });

    function addMessage(text, type) {
        const bubble = document.createElement('div');
        bubble.className = 'assistant-msg ' + type;
        bubble.textContent = text;
        messages.appendChild(bubble);
        messages.scrollTop = messages.scrollHeight;
        return bubble;
    }

    async function ask(question) {
        const message = (question || input.value).trim();

        if (!message) {
            return;
        }

        input.value = '';
        addMessage(message, 'user');

        const pending = addMessage(config.dataset.thinking, 'bot assistant-thinking');

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ message: message }),
            });

            if (!response.ok) {
                throw new Error('Request failed');
            }

            const data = await response.json();
            pending.remove();
            addMessage(data.reply, 'bot');
        } catch (error) {
            pending.remove();
            addMessage(config.dataset.error, 'bot');
        }
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        ask();
    });

    document.querySelectorAll('[data-question]').forEach(function (button) {
        button.addEventListener('click', function () {
            ask(button.dataset.question);
        });
    });
})();
