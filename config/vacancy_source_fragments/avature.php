<?php

return [
    'avature' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 50,
        'max_jobs' => 300,
        'companies' => [
            'siemens' => [
                'name' => 'Siemens',
                'base_url' => 'https://jobs.siemens.com',
                'portal' => 'en_US/externaljobs',
            ],
        ],
    ],
];
