<?php

return [
    'recruitee' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,
        'companies' => [
            // Portal oficial de carreiras do CPQD hospedado no Recruitee.
            'cpqd' => [
                'name' => 'CPQD',
                'url' => 'https://cpqd.recruitee.com',
                'api_token' => env('RECRUITEE_CPQD_CAREERS_TOKEN'),
            ],
        ],
    ],
];
