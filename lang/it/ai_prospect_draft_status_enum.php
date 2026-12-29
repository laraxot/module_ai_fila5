<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait: `ai::ai_prospect_draft_status_enum.values.<valore>.<attributo>`.
return [
    'values' => [
        'draft' => [
            'label' => 'Bozza',
            'color' => 'gray',
            'icon' => 'heroicon-o-pencil-square',
        ],
        'pending_review' => [
            'label' => 'Da revisionare',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
        ],
        'reviewed' => [
            'label' => 'Revisionata',
            'color' => 'info',
            'icon' => 'heroicon-o-check',
        ],
        'sent' => [
            'label' => 'Inviata',
            'color' => 'success',
            'icon' => 'heroicon-o-paper-airplane',
        ],
        'suppressed' => [
            'label' => 'Bloccata',
            'color' => 'danger',
            'icon' => 'heroicon-o-no-symbol',
        ],
    ],
];
