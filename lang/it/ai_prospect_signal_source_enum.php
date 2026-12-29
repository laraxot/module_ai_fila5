<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait: `ai::ai_prospect_signal_source_enum.values.<valore>.<attributo>`.
return [
    'values' => [
        'csv' => [
            'label' => 'File CSV',
            'color' => 'gray',
            'icon' => 'heroicon-o-table-cells',
        ],
        'osm' => [
            'label' => 'OpenStreetMap',
            'color' => 'info',
            'icon' => 'heroicon-o-map',
        ],
        'public_listing' => [
            'label' => 'Elenco pubblico',
            'color' => 'info',
            'icon' => 'heroicon-o-building-storefront',
        ],
        'website_signals' => [
            'label' => 'Segnali dal sito web',
            'color' => 'primary',
            'icon' => 'heroicon-o-globe-alt',
        ],
        'email_verification' => [
            'label' => 'Verifica dell\'email',
            'color' => 'success',
            'icon' => 'heroicon-o-at-symbol',
        ],
    ],
];
