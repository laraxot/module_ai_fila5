<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait: `ai::ai_suppression_reason_enum.values.<valore>.<attributo>`.
return [
    'values' => [
        'do_not_contact' => [
            'label' => 'Do not contact',
            'color' => 'danger',
            'icon' => 'heroicon-o-no-symbol',
        ],
        'unsubscribed' => [
            'label' => 'Unsubscribed',
            'color' => 'warning',
            'icon' => 'heroicon-o-bell-slash',
        ],
        'bounced' => [
            'label' => 'Bounced',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrow-uturn-left',
        ],
        'invalid_email' => [
            'label' => 'Invalid email',
            'color' => 'gray',
            'icon' => 'heroicon-o-exclamation-triangle',
        ],
        'gdpr_request' => [
            'label' => 'GDPR request',
            'color' => 'danger',
            'icon' => 'heroicon-o-shield-exclamation',
        ],
    ],
];
