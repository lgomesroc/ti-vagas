<?php

return [
    'jobii' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 300,
        'companies' => [
            'south-system' => [
                'name' => 'South System',
                'url' => 'https://vagas.jobii.com.br/vagas',
            ],
        ],
    ],
];
