<?php

return [
    'abler' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 250,
        'page_size' => 12,
        'max_jobs' => 3000,
        'initial_lookback_days' => 60,
    ],
];
