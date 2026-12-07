<?php

return [
    'inhire' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs_per_tenant' => 200,
        'max_jobs_total' => 3000,
        'request_delay_ms' => 150,
    ],
];
