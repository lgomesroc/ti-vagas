<?php

return [
    'journy' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 10,
        'max_jobs' => 300,
        'initial_lookback_days' => 60,
        'request_delay_ms' => 150,

        'companies' => [
            'onebrain' => [
                'name' => 'Onebrain',
            ],
            'outforce' => [
                'name' => 'Outforce',
            ],
        ],
    ],
];
