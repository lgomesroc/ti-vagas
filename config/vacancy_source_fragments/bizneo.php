<?php

return [
    'bizneo' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),

        'companies' => [
            // Portal oficial da ASC Brazil no Bizneo ATS.
            'asc-brazil' => [
                'name' => 'ASC Brazil',
                'url' => 'https://vagas.ascbrazil.com.br/jobs',
            ],

            'veloe' => [
                'name' => 'Veloe',
                'url' => 'https://vagas.veloe.com.br/',
            ],
        ],
    ],
];
