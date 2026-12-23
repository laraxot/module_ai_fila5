<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Impostazioni',
        'group' => 'Configurazione',
        'icon' => 'heroicon-o-cog-6-tooth',
        'sort' => 99,
    ],
    'title' => 'Impostazioni',
    'fields' => [
        'chat_model' => [
            'label' => 'Modello chat',
            'placeholder' => 'gpt-4o-mini',
            'helper_text' => 'Nome del modello accettato dall\'endpoint qui sotto (es. gpt-4o-mini su OpenAI, openai/gpt-oss-120b su Groq). Usato da classificazione ticket, suggerimenti e compressione del contesto.',
            'tooltip' => '',
            'description' => '',
        ],
        'chat_temperature' => [
            'label' => 'Temperatura',
            'placeholder' => '0.3',
            'helper_text' => 'Da 0 (risposte stabili) a 2 (più varie). Per risposte JSON conviene restare bassi.',
            'tooltip' => '',
            'description' => '',
        ],
        'timeout' => [
            'label' => 'Timeout richieste (secondi)',
            'placeholder' => '30',
            'helper_text' => 'Attesa massima per ogni richiesta di classificazione e suggerimento dei ticket.',
            'tooltip' => '',
            'description' => '',
        ],
        'retry_attempts' => [
            'label' => 'Tentativi per richiesta',
            'placeholder' => '3',
            'helper_text' => 'Quante volte riprovare una richiesta ticket fallita, con attesa crescente tra un tentativo e l\'altro.',
            'tooltip' => '',
            'description' => '',
        ],
        'openai_base_url' => [
            'label' => 'Indirizzo base delle API',
            'placeholder' => 'https://api.openai.com/v1',
            'helper_text' => 'Indirizzo delle API compatibili con OpenAI usate per i ticket, senza barra finale. La chiave API resta nel file .env.',
            'tooltip' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'save' => [
            'label' => 'Salva',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Salva',
        ],
        'profile' => [
            'label' => 'Profilo',
            'icon' => 'heroicon-o-user-circle',
            'tooltip' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
            'icon' => 'heroicon-o-arrow-left-on-rectangle',
            'tooltip' => 'Esci',
        ],
    ],
];
