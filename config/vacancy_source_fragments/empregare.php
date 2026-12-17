<?php

return [
    'empregare' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 20,
        'page_size' => 50,
        'max_jobs' => 500,
        'initial_lookback_days' => 60,
        'companies' => [
            'sicoob' => [
                'name' => 'Centro Cooperativo Sicoob',
                'url' => 'https://sicoob.empregare.com',
                'culture' => 'pt-br',
            ],
        ],
    ],
];
