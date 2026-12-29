<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait: `ai::ai_prospect_status_enum.values.<valore>.<attributo>`.
return [
    'values' => [
        'new' => [
            'label' => 'Nuovo',
            'color' => 'info',
            'icon' => 'heroicon-o-sparkles',
        ],
        'qualified' => [
            'label' => 'Qualificato',
            'color' => 'primary',
            'icon' => 'heroicon-o-check-badge',
        ],
        'contacted' => [
            'label' => 'Contattato',
            'color' => 'warning',
            'icon' => 'heroicon-o-envelope',
        ],
        'cold_lost' => [
            'label' => 'Freddo o perso',
            'color' => 'gray',
            'icon' => 'heroicon-o-x-circle',
        ],
        'won' => [
            'label' => 'Vinto',
            'color' => 'success',
            'icon' => 'heroicon-o-trophy',
        ],
    ],
];
