<?php

declare(strict_types=1);

return [
    'label' => 'Prospect',
    'plural_label' => 'Prospects',
    'navigation' => [
        'label' => 'Prospects',
        'group' => 'Prospects',
        'icon' => 'heroicon-o-user-group',
        'sort' => 9,
    ],
    'fields' => [
        'name' => [
            'label' => 'Company',
        ],
        'domain' => [
            'label' => 'Domain',
        ],
        'website' => [
            'label' => 'Website',
        ],
        'phone' => [
            'label' => 'Phone',
        ],
        'industry' => [
            'label' => 'Industry',
        ],
        'city' => [
            'label' => 'City',
        ],
        'region' => [
            'label' => 'Region',
        ],
        'country_code' => [
            'label' => 'Country',
        ],
        'status' => [
            'label' => 'Status',
        ],
        'summary' => [
            'label' => 'Summary',
        ],
        'source' => [
            'label' => 'Source',
        ],
        'source_url' => [
            'label' => 'Source URL',
        ],
        'source_at' => [
            'label' => 'Collected at',
        ],
    ],
    'table' => [
        'empty_heading' => 'No prospects',
        'empty_description' => 'There are no prospects to show: clear the active filters.',
    ],
    'filters' => [
        'status' => [
            'label' => 'Status',
        ],
    ],
];
