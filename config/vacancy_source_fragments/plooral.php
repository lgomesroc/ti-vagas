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
            // Exact Sales: portal oficial de carreiras na Plooral/Enlizt.
            'exact-sales' => [
                'name' => 'Exact Sales',
                'subdomain' => 'exactsales',
            ],
            // Betha Sistemas: portal oficial de carreiras na Plooral/Enlizt.
            'betha' => [
                'name' => 'Betha Sistemas',
                'subdomain' => 'betha',
            ],
            // AltoQi: portal oficial de carreiras na Plooral/Enlizt.
            'altoqi' => [
                'name' => 'AltoQi',
                'subdomain' => 'grupoaltoqi',
            ],
        ],
    ],
];
