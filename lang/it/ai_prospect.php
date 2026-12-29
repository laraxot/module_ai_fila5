<?php

declare(strict_types=1);

return [
    'label' => 'Cliente potenziale',
    'plural_label' => 'Clienti potenziali',
    'navigation' => [
        'label' => 'Clienti potenziali',
        'group' => 'Clienti potenziali',
        'icon' => 'heroicon-o-user-group',
        'sort' => 9,
    ],
    'fields' => [
        'name' => [
            'label' => 'Azienda',
        ],
        'domain' => [
            'label' => 'Dominio',
        ],
        'website' => [
            'label' => 'Sito web',
        ],
        'phone' => [
            'label' => 'Telefono',
        ],
        'industry' => [
            'label' => 'Settore',
        ],
        'city' => [
            'label' => 'Città',
        ],
        'region' => [
            'label' => 'Regione',
        ],
        'country_code' => [
            'label' => 'Paese',
        ],
        'status' => [
            'label' => 'Stato',
        ],
        'summary' => [
            'label' => 'Sintesi',
        ],
        'source' => [
            'label' => 'Fonte',
        ],
        'source_url' => [
            'label' => 'Indirizzo della fonte',
        ],
        'source_at' => [
            'label' => 'Raccolto il',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun cliente potenziale',
        'empty_description' => 'Non ci sono clienti potenziali da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'status' => [
            'label' => 'Stato',
        ],
    ],
];
