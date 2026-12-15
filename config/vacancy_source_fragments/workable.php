<?php

return [
    'workable' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'recargapay' => [
                'name' => 'RecargaPay',
            ],
            'workana-premium' => [
                'name' => 'Workana',
            ],
            // Portal oficial de carreiras da BigDataCorp publicado no Workable.
            'bigdatacorp' => [
                'name' => 'BigDataCorp',
            ],
            // Portal oficial da Loggi no Workable.
            'loggi' => [
                'name' => 'Loggi',
            ],
        ],
    ],
];
