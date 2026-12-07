<?php

return [
    'mindsight' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'guidance' => [
                'name' => 'Guidance',
                'url' => 'https://oportunidades.mindsight.com.br/guidance',
            ],

            'sankhya' => [
                'name' => 'Sankhya',
                'url' => 'https://oportunidades.mindsight.com.br/sankhya',
            ],
        ],
    ],
];
