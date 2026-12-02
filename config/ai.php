<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | OpenAI Model
    |--------------------------------------------------------------------------
    |
    | The default model to use for completions.
    */
    'model' => config('services.openai.model', 'gpt-3.5-turbo-instruct'),

    /*
    |--------------------------------------------------------------------------
    | Chat Model
    |--------------------------------------------------------------------------
    |
    | The default model to use for chat completions.
    */
    'chat_model' => config('services.openai.chat_model', 'gpt-3.5-turbo'),

    /*
    |--------------------------------------------------------------------------
    | Temperature
    |--------------------------------------------------------------------------
    |
    | Controls randomness in outputs. Lower values are more deterministic.
    | Range: 0.0 - 2.0
    */
    'temperature' => config('services.openai.temperature', 0.7),

    /*
    |--------------------------------------------------------------------------
    | Max Tokens
    |--------------------------------------------------------------------------
    |
    | Maximum number of tokens to generate in the completion.
    */
    'max_tokens' => config('services.openai.max_tokens', 1500),

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Configuration for rate limiting API calls.
    */
    'rate_limit' => [
        'max_predictions_per_request' => is_numeric(config('services.openai.max_predictions', 100))
            ? (int) config('services.openai.max_predictions', 100)
            : 100,
        'delay_between_calls_ms' => is_numeric(config('services.openai.delay_ms', 1000))
            ? (int) config('services.openai.delay_ms', 1000)
            : 1000,
        'timeout_seconds' => is_numeric(config('services.openai.timeout', 30))
            ? (int) config('services.openai.timeout', 30)
            : 30,
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    |
    | Enable or disable logging for AI operations.
    */
    'logging' => config('services.openai.logging', true),

    /*
    |--------------------------------------------------------------------------
    | Assistant (base di conoscenza + passaggio a una persona)
    |--------------------------------------------------------------------------
    |
    | Il modulo AI e' agnostico: le parole che fanno passare subito la domanda
    | a una persona le decide il modulo del progetto che usa l'assistente
    | (es. ['rimborso', 'reclamo', 'avvocato']). Vuoto = nessun filtro
    | deterministico, restano le regole del prompt.
    */
    'assistant' => [
        'handoff_keywords' => [],
        'max_sources' => 5,
    ],

    /*
    |--------------------------------------------------------------------------
    | Business prospecting (default OFF, no email transport)
    |--------------------------------------------------------------------------
    |
    | Must be enabled explicitly after the project has chosen its ICP, legal
    | basis, data-source license and allowed workspaces. No automatic outreach.
    */
    'prospecting' => [
        'enabled' => (bool) env('AI_PROSPECTING_ENABLED', false),

        // Weight of each page signal in the 0-100 score: set them to what your offer solves (ICP).
        'signal_weights' => [
            'manual_booking_only' => 35,
            'manual_order_only' => 30,
            'catalogue_link' => 10,
            'no_viewport' => 15,
            'no_structured_data' => 10,
            'no_analytics_tag' => 5,
        ],

        // SSRF-safe fetch of ONE public page per site (FetchPublicPageAction). Off until reviewed.
        'fetch' => [
            'enabled' => (bool) env('AI_PROSPECTING_FETCH_ENABLED', false),
            'timeout_seconds' => 10,
            'max_bytes' => 2097152,
            'max_redirects' => 3,
            'user_agent' => 'LaraxotProspectBot/1.0 (+one public page per site)',
        ],

        // Legal gate (CheckProspectOutreachPermissionAction). Without a consent row every channel that reaches a
        // person is closed. Open a channel for a country ('IT', or '*' for any) ONLY after legal review, e.g.
        // ['*' => ['phone']]. Nothing is open by default: in Italy a public address is not consent (art. 130).
        'outreach' => [
            'open_channels' => [],
            'daily_cap' => 50,
        ],

        // Identity printed in every draft footer.
        'sender' => [
            'company' => env('AI_PROSPECTING_SENDER_COMPANY'),
            'name' => env('AI_PROSPECTING_SENDER_NAME'),
            'address' => env('AI_PROSPECTING_SENDER_ADDRESS'),
        ],

        'follow_up' => [
            'gaps' => [2, 2, 4],
            'silence_days' => 30,
        ],

        'win_back' => [
            'lost_wait_days' => 60,
            'competitor_wait_days' => 180,
            'cooldown_days' => 90,
            'quiet_days' => 30,
        ],

        'forecast' => [
            'min_history' => 10,
            'quiet_days' => 14,
        ],
    ],

];
