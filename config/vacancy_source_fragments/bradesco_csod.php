<?php

return [
    'bradesco_csod' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 500,

        'companies' => [
            'bradesco' => [
                'name' => 'Bradesco',
                'url' => 'https://bradesco.csod.com/ux/ats/careersite/1/home?c=bradesco',
                'site_number' => 1,
            ],
            'bradesco-seguros' => [
                'name' => 'Bradesco Seguros',
                'url' => 'https://bradesco.csod.com/ux/ats/careersite/3/home?c=bradesco',
                'site_number' => 3,
            ],
        ],
    ],
];
