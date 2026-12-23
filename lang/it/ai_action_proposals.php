<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'Assistente AI',
        'label' => 'Proposte di azione AI',
    ],
    'fields' => [
        'id' => [
<<<<<<< .merge_file_ckvNun
            'label' => 'N.',
        ],
        'thread' => [
            'label' => 'Conversazione',
=======
            'label' => 'ID',
        ],
        'thread' => [
>>>>>>> .merge_file_S4pJ9J
            'public_id' => [
                'label' => 'Conversazione',
            ],
        ],
        'type' => [
<<<<<<< .merge_file_ckvNun
            'label' => 'Cosa propone',
=======
            'label' => 'Tipo',
>>>>>>> .merge_file_S4pJ9J
        ],
        'status' => [
            'label' => 'Stato',
        ],
        'preview' => [
<<<<<<< .merge_file_ckvNun
            'label' => 'Proposta',
        ],
        'payload' => [
            'label' => 'Dati della proposta',
        ],
        'result' => [
            'label' => 'Esito',
        ],
        'error' => [
            'label' => 'Errore',
        ],
        'confirmed_at' => [
            'label' => 'Confermata il',
        ],
        'executed_at' => [
            'label' => 'Eseguita il',
        ],
        'created_at' => [
            'label' => 'Proposta il',
        ],
        'updated_at' => [
            'label' => 'Aggiornata il',
        ],
    ],
    'actions' => [
        'view' => ['label' => 'Apri'],
        'layout' => ['label' => 'Cambia vista'],
=======
            'label' => 'Anteprima',
        ],
        'created_at' => [
            'label' => 'Creata il',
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
        'confirm' => [
            'label' => 'Conferma',
        ],
        'cancel' => [
            'label' => 'Annulla',
        ],
>>>>>>> .merge_file_S4pJ9J
    ],
];
