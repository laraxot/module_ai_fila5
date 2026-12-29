<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait: `ai::ai_prospect_draft_status_enum.values.<valore>.<attributo>`.
return [
    'values' => [
        'draft' => [
            'label' => 'Draft',
            'color' => 'gray',
            'icon' => 'heroicon-o-pencil-square',
        ],
        'pending_review' => [
            'label' => 'Pending review',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
        ],
        'reviewed' => [
            'label' => 'Reviewed',
            'color' => 'info',
            'icon' => 'heroicon-o-check',
        ],
        'sent' => [
            'label' => 'Sent',
            'color' => 'success',
            'icon' => 'heroicon-o-paper-airplane',
        ],
        'suppressed' => [
            'label' => 'Suppressed',
            'color' => 'danger',
            'icon' => 'heroicon-o-no-symbol',
        ],
    ],
];
