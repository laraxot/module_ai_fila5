<?php

declare(strict_types=1);

// File parziale (lotto filtri/empty #1315): le chiavi mancanti ricadono sulla lingua di fallback.
return [
    'table' => [
        'empty_heading' => 'No knowledge entries',
        'empty_description' => 'There are no entries to show: create the first entry or clear the active filters.',
    ],
    'filters' => [
        'collection' => [
            'label' => 'Collection',
        ],
        'is_active' => [
            'label' => 'Active',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-book-open',
    ],
];
