<?php

return [
    'recrutai' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'grupobamaq' => [
                'name' => 'Grupo Bamaq',
                'domain' => 'grupobamaq.jobs.recrut.ai',
            ],

            'tpfengenharia' => [
                'name' => 'TPF Engenharia',
                'domain' => 'tpfengenharia.jobs.recrut.ai',
            ],

            'itrecruiter' => [
                'name' => 'iTRecruiter',
                'domain' => 'itrecruiter.jobs.recrut.ai',
            ],

            // Datum: portal oficial de carreiras na Recrut.AI.
            'datum' => [
                'name' => 'Datum',
                'domain' => 'datum.jobs.recrut.ai',
            ],
                    'petlove' => [
                'name' => 'Petlove',
                'domain' => 'petlove.jobs.recrut.ai',
            ],
],
    ],
];
