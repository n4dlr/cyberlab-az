<?php

return [
    'content_path' => env('CONTENT_PATH', base_path('../../content')),
    'orchestrator_url' => env('ORCHESTRATOR_URL', 'http://orchestrator:8000'),
    'orchestrator_token' => env('ORCH_SERVICE_TOKEN', 'change-me-orchestrator-token'),
    'terminal_secret' => env('ORCH_TERMINAL_SECRET', 'change-me-terminal-secret'),
    'flag_hmac_secret' => env('FLAG_HMAC_SECRET', 'change-me-flag-hmac-secret-32bytes'),
    'max_active_labs_per_user' => (int) env('MAX_ACTIVE_LABS_PER_USER', 2),
];
