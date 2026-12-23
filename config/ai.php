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
    | Provider per le risposte strutturate (RequestStructuredChatAction)
    |--------------------------------------------------------------------------
    |
    | Qualsiasi API compatibile con OpenAI Chat Completions. Predefinito: OpenRouter
    | (un'unica chiave per i modelli di molti fornitori). Il modulo AI resta agnostico:
    | prompt e schema li passa il modulo del progetto che lo usa.
    |
    | models: il primo e' il principale, gli altri sono riserve provate in ordine da
    | OpenRouter se il primo non risponde (parametro "models").
    | web_search_mode: "tool" (server tool openrouter:web_search, attuale) oppure
    | "plugin" ({"id":"web"}, deprecato ma accettato da Chat Completions).
    */
    'default_provider' => config('services.ai.provider', 'openrouter'),

    // Provider di riserva, in ordine, se il principale fallisce (rete, errore HTTP, risposta non valida).
    // Si saltano quelli senza ricerca web quando la richiesta la chiede: meglio nessuna risposta che fatti non verificati.
    'fallback_providers' => array_values(array_filter(array_map('trim', explode(',', is_string(config('services.ai.fallback_providers')) ? config('services.ai.fallback_providers') : '')))),

    'providers' => [
        'openrouter' => [
            'base_url' => config('services.openrouter.base_url', 'https://openrouter.ai/api/v1'),
            'api_key' => config('services.openrouter.api_key'),
            'models' => array_values(array_filter(array_map('trim', explode(',', is_string(config('services.openrouter.model')) ? config('services.openrouter.model') : '')))),
            // OpenRouter mostra il sito nelle sue statistiche (facoltativi)
            'app_url' => config('services.openrouter.app_url'),
            'app_name' => config('services.openrouter.app_name'),
            'timeout' => is_numeric(config('services.openrouter.timeout')) ? (int) config('services.openrouter.timeout') : 120,
            'web_search_mode' => config('services.openrouter.web_search_mode', 'plugin'),
            'web_search_max_results' => is_numeric(config('services.openrouter.web_search_max_results')) ? (int) config('services.openrouter.web_search_max_results') : 5,
            // estensioni OpenRouter: models (riserve), provider.require_parameters, plugins, ricerca web
            'flavor' => 'openrouter',
            'web_search' => true,
        ],
        // API compatibile OpenAI "pura": un modello per chiamata (riserve provate in ordine), niente plugin,
        // niente ricerca web.
        'groq' => [
            'base_url' => config('services.groq.base_url', 'https://api.groq.com/openai/v1'),
            'api_key' => config('services.groq.api_key'),
            'models' => array_values(array_filter(array_map('trim', explode(',', is_string(config('services.groq.model')) ? config('services.groq.model') : '')))),
            'timeout' => is_numeric(config('services.groq.timeout')) ? (int) config('services.groq.timeout') : 60,
            'flavor' => 'openai',
            'web_search' => false,
        ],
    ],

    /*
    | Ricerca gratuita di riserva: se la richiesta vuole la ricerca web ma nessun provider riesce a farla
    | (nessuno la offre, credito finito, errore), si cercano estratti su Wikipedia e li si passa nel prompt a
    | qualsiasi provider. Il risultato porta grounding = "wikipedia": chi chiama decide quanto fidarsi.
    */
    'grounding' => [
        'enabled' => filter_var(config('services.ai.grounding', true), FILTER_VALIDATE_BOOL),
        'languages' => array_values(array_filter(array_map('trim', explode(',', is_string(config('services.ai.grounding_languages')) ? config('services.ai.grounding_languages') : 'it,en')))),
        // Wikimedia vuole nome/versione e un contatto: "Predict/1.0 (https://tuosito.it; email@tuosito.it)"
        'user_agent' => config('services.ai.grounding_user_agent'),
    ],

];
