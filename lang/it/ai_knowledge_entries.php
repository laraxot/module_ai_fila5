<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'collection' => [
            'label' => 'Raccolta',
        ],
        'question' => [
            'label' => 'Domanda',
        ],
        'answer' => [
            'label' => 'Risposta',
        ],
        'is_active' => [
            'label' => 'Attiva',
        ],
        'updated_at' => [
            'label' => 'Aggiornata il',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Nuovo',
        ],
        'layout' => [
            'label' => 'Layout',
        ],
        'view' => [
            'label' => 'Visualizza',
        ],
        'edit' => [
            'label' => 'Modifica',
        ],
        'delete' => [
            'label' => 'Elimina',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessuna voce di conoscenza',
        'empty_description' => 'Non ci sono voci da mostrare: crea la prima voce o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'collection' => [
            'label' => 'Collezione',
        ],
        'is_active' => [
            'label' => 'Attiva',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-book-open',
    ],
];
