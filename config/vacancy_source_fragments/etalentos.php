<?php

return [
    'etalentos' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,
        'companies' => [
            // Página pública oficial da Carsystem no ATS eTalentos.
            'carsystem' => [
                'name' => 'Carsystem',
                'url' => 'https://cs.etalentos.com.br/oportunidades/',
            ],
        ],
    ],
];
