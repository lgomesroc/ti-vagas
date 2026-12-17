<?php

return [
    'smartrecruiters' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 500,

        'companies' => [
            // Portal oficial de carreiras da Macher Tecnologia.
            'MacherServiosEmTecnologiaEIRELI' => [
                'name' => 'Macher Tecnologia',
            ],

            // Portal oficial de carreiras da Bosch Brasil.
            'BoschGroup' => [
                'name' => 'Bosch Group',
            ],
        ],
    ],
];
