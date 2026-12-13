<?php

return [
    'plooral' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'lopes' => [
                'name' => 'Lopes Consultoria',
                'subdomain' => 'lopes',
            ],
            // Betha Sistemas: portal oficial de carreiras na Plooral/Enlizt.
            'betha' => [
                'name' => 'Betha Sistemas',
                'subdomain' => 'betha',
            ],
        ],
    ],
];
