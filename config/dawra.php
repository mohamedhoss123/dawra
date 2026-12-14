<?php

return [
    'demo_enabled' => (bool) env('DAWRA_DEMO_ENABLED', false),
    'demo_email' => env('DAWRA_DEMO_EMAIL', 'nour@dawra.app'),
    'currency' => 'EGP',
    'supported_locales' => ['en', 'ar'],

    'ai' => [
        'enabled' => (bool) env('DAWRA_AI_ENABLED', false),
        'key' => env('OPENCODE_API_KEY'),
        'base_url' => env('OPENCODE_BASE_URL', 'https://opencode.ai/inference/go'),
        'model' => env('OPENCODE_MODEL', 'deepseek-v4.1-flash'),
        'timeout' => (int) env('DAWRA_AI_TIMEOUT', 20),
    ],
];
