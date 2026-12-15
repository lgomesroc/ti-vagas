<?php

return [
    'compleo' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'providerit' => [
                'name' => 'Provider IT',
            ],
            'ntconsult' => [
                'name' => 'NTConsult',
            ],
            // Portal oficial de carreiras da Finch Soluções na Compleo.
            'finchsolucoes' => [
                'name' => 'Finch Soluções',
            ],
        ],
    ],
];
