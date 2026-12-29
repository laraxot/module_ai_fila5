<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => ['label' => 'No.'],
        'thread' => ['label' => 'Conversation', 'public_id' => ['label' => 'Conversation']],
        'type' => ['label' => 'Proposes'],
        'status' => ['label' => 'Status'],
        'preview' => ['label' => 'Proposal'],
        'payload' => ['label' => 'Proposal data'],
        'result' => ['label' => 'Result'],
        'error' => ['label' => 'Error'],
        'confirmed_at' => ['label' => 'Confirmed at'],
        'executed_at' => ['label' => 'Executed at'],
        'created_at' => ['label' => 'Proposed at'],
        'updated_at' => ['label' => 'Updated at'],
    ],
    'actions' => [
        'view' => ['label' => 'Open'],
        'layout' => ['label' => 'Change view'],
    ],
    'table' => [
        'empty_heading' => 'No AI proposals',
        'empty_description' => 'There are no proposals to confirm: clear the active filters.',
    ],
    'filters' => [
        'status' => [
            'label' => 'Status',
        ],
        'type' => [
            'label' => 'Type',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-sparkles',
    ],
];
