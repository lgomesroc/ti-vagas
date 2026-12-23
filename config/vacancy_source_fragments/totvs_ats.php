<?php

return [
    'totvs_ats' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 500,

        'companies' => [
            // Portal oficial de carreiras da Sesatech no TOTVS ATS.
            'sesatech' => [
                'name' => 'Sesatech',
                'url' => 'https://atracaodetalentos.totvs.app/sesatechcarreiras',
            ],

            'vempratotvs' => [
                'name' => 'TOTVS',
                'url' => 'https://atracaodetalentos.totvs.app/vempratotvs/extended',
            ],

            'carreiratotvslinx' => [
                'name' => 'Linx',
                'url' => 'https://atracaodetalentos.totvs.app/carreiratotvslinx/extended',
            ],

            'elotech' => [
                'name' => 'Elotech',
                'url' => 'https://atracaodetalentos.totvs.app/elotech/extended',
            ],

            'vagasnetfive' => [
                'name' => 'Netfive',
                'url' => 'https://atracaodetalentos.totals.app/vagasnetfive',
            ],

            'vagasolor' => [
                'name' => 'Solor Tecnologia',
                'url' => 'https://atracaodetalentos.totvs.app/vagasolor',
            ],

            'performait' => [
                'name' => 'PERFORMA_IT',
                'url' => 'https://atracaodetalentos.totvs.app/performait/extended',
            ],

            'v8carreira' => [
                'name' => 'V8.TECH',
                'url' => 'https://atracaodetalentos.totvs.app/v8carreira',
            ],

            // Portal oficial de carreiras da Nava no TOTVS Talent.
            'nava' => [
                'name' => 'Nava | Tech for Business',
                'url' => 'https://atracaodetalentos.totvs.app/carreira/extended',
            ],
            'santos-fc' => [
                'name' => 'Santos Futebol Clube',
                'url' => 'https://atracaodetalentos.totvs.app/santosfc',
            ],
            // Portal oficial de carreiras da Adaptive Tecnologia no TOTVS ATS.
            'vemseradaptive' => [
                'name' => 'Adaptive Tecnologia',
                'url' => 'https://atracaodetalentos.totvs.app/vemseradaptive',
            ],
            // Portal oficial de carreiras da eCOMEX (New Soft Intelligence).
            'nsi-ecomex' => [
                'name' => 'eCOMEX (New Soft Intelligence)',
                'url' => 'https://atracaodetalentos.totvs.app/vagasecomex',
            ],
        ],
    ],
];
