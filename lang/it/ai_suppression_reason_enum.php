<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait: `ai::ai_suppression_reason_enum.values.<valore>.<attributo>`.
return [
    'values' => [
        'do_not_contact' => [
            'label' => 'Non contattare',
            'color' => 'danger',
            'icon' => 'heroicon-o-no-symbol',
        ],
        'unsubscribed' => [
            'label' => 'Disiscritto',
            'color' => 'warning',
            'icon' => 'heroicon-o-bell-slash',
        ],
        'bounced' => [
            'label' => 'Email respinta',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrow-uturn-left',
        ],
        'invalid_email' => [
            'label' => 'Email non valida',
            'color' => 'gray',
            'icon' => 'heroicon-o-exclamation-triangle',
        ],
        'gdpr_request' => [
            'label' => 'Richiesta GDPR',
            'color' => 'danger',
            'icon' => 'heroicon-o-shield-exclamation',
        ],
    ],
];
