<?php

return [
    'eightfold' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 300,
        'initial_lookback_days' => 60,
        'request_delay_ms' => 150,
        'companies' => [
            'mercadolibre' => [
                'name' => 'Mercado Livre',
                'tenant' => 'mercadolibre',
                'domain' => 'mercadolibre.com',
                'career_url' => 'https://mercadolibre.eightfold.ai/careers',
            ],
            'ericsson' => [
                'name' => 'Ericsson',
                'tenant' => 'ericsson',
                'domain' => 'ericsson.com',
                'career_url' => 'https://jobs.ericsson.com/careers',
            ],
        ],
    ],
];
