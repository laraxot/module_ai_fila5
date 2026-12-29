<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Einstellungen',
        'group' => 'Konfiguration',
        'icon' => 'heroicon-o-cog-6-tooth',
        'sort' => 99,
    ],
    'title' => 'Einstellungen',
    'fields' => [
        'free_models_only' => [
            'label' => 'Nur kostenlose Modelle',
            'placeholder' => '',
            'helper_text' => 'Wenn aktiv, werden kostenpflichtige Modelle vor jedem Aufruf verworfen (OpenRouter: nur :free und openrouter/free).',
            'tooltip' => '',
            'description' => '',
        ],
        'vision_providers' => [
            'label' => 'Anbieter für Bilder',
            'placeholder' => '',
            'helper_text' => 'Der Reihe nach: Antwortet der erste nicht, wird der nächste versucht (groq, openrouter).',
            'tooltip' => '',
            'description' => '',
        ],
        'vision_models' => [
            'label' => 'Modelle für Bilder',
            'placeholder' => '',
            'helper_text' => 'Pro Anbieter; mehrere Modelle durch Kommas getrennt (OpenRouter versucht sie der Reihe nach).',
            'tooltip' => '',
            'description' => '',
        ],
        'vision_timeout' => [
            'label' => 'Zeitlimit für Bilder (Sekunden)',
            'placeholder' => '',
            'helper_text' => 'Maximale Wartezeit zum Lesen eines Fotos.',
            'tooltip' => '',
            'description' => '',
        ],
        'image_model' => [
            'label' => 'Modell zur Bildbearbeitung',
            'placeholder' => '',
            'helper_text' => 'Nur OpenRouter. Kein kostenloses Modell erzeugt Bilder.',
            'tooltip' => '',
            'description' => '',
        ],
        'assistant_providers' => [
            'label' => 'Anbieter des Assistenten',
            'placeholder' => '',
            'helper_text' => 'Der Reihe nach: Antwortet der erste nicht, wird der nächste versucht.',
            'tooltip' => '',
            'description' => '',
        ],
        'assistant_models' => [
            'label' => 'Modelle des Assistenten',
            'placeholder' => '',
            'helper_text' => 'Textmodell pro Anbieter.',
            'tooltip' => '',
            'description' => '',
        ],
        'assistant_timeout' => [
            'label' => 'Zeitlimit des Assistenten (Sekunden)',
            'placeholder' => '',
            'helper_text' => 'Maximale Wartezeit auf eine Chat-Antwort.',
            'tooltip' => '',
            'description' => '',
        ],
        'model' => [
            'label' => 'Completion-Modell',
            'placeholder' => 'gpt-3.5-turbo-instruct',
            'helper_text' => 'Modell zur Erzeugung der Vorhersagen (GeneratePredictionsAction).',
            'tooltip' => '',
            'description' => '',
        ],
        'chat_model' => [
            'label' => 'Chat-Modell',
            'placeholder' => 'gpt-4o-mini',
            'helper_text' => 'Vom Anbieter unterstütztes Modell für Vorhersageentwürfe, Klassifizierung und Vorschläge.',
            'tooltip' => '',
            'description' => '',
        ],
        'temperature' => [
            'label' => 'Temperatur der Vorhersagen',
            'placeholder' => '0.7',
            'helper_text' => 'Zufälligkeit der Vorhersagen: von 0 (deterministisch) bis 2.',
            'tooltip' => '',
            'description' => '',
        ],
        'chat_temperature' => [
            'label' => 'Temperatur der Entwürfe',
            'placeholder' => '0.6',
            'helper_text' => 'Zufälligkeit der Vorhersageentwürfe: von 0 (deterministisch) bis 2.',
            'tooltip' => '',
            'description' => '',
        ],
        'max_tokens' => [
            'label' => 'Maximale Tokens pro Vorhersage',
            'placeholder' => '1500',
            'helper_text' => 'Maximale Länge der für die Vorhersagen erzeugten Antwort.',
            'tooltip' => '',
            'description' => '',
        ],
        'timeout' => [
            'label' => 'Zeitlimit für Anfragen (Sekunden)',
            'placeholder' => '30',
            'helper_text' => 'Maximale Wartezeit für jede Klassifizierungs- und Vorschlagsanfrage zu Tickets.',
            'tooltip' => '',
            'description' => '',
        ],
        'retry_attempts' => [
            'label' => 'Versuche pro Anfrage',
            'placeholder' => '3',
            'helper_text' => 'Wie oft eine fehlgeschlagene Ticketanfrage mit wachsender Wartezeit zwischen den Versuchen wiederholt wird.',
            'tooltip' => '',
            'description' => '',
        ],
        'openai_base_url' => [
            'label' => 'Basisadresse der APIs',
            'placeholder' => 'https://api.openai.com/v1',
            'helper_text' => 'Adresse der für Tickets verwendeten OpenAI-kompatiblen APIs, ohne abschließenden Schrägstrich. Der API-Schlüssel bleibt in der .env-Datei.',
            'tooltip' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'save' => [
            'label' => 'Speichern',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Speichern',
        ],
        'profile' => [
            'label' => 'Profil',
            'icon' => 'heroicon-o-user-circle',
            'tooltip' => 'Profil',
        ],
        'logout' => [
            'label' => 'Abmelden',
            'icon' => 'heroicon-o-arrow-left-on-rectangle',
            'tooltip' => 'Abmelden',
        ],
        'add' => [
            'label' => 'Hinzufügen',
        ],
        'delete' => [
            'label' => 'Löschen',
        ],
        'reorder' => [
            'label' => 'Neu anordnen',
        ],
    ],
];
