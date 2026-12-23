<?php

return [
    'vagas' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'sgr' => [
                'name' => 'SGR',
                'url' => 'https://trabalheconosco.vagas.com.br/editoragloboeradio/oportunidades',
            ],
            'editora-globo' => [
                'name' => 'EDITORA GLOBO',
                'url' => 'https://trabalheconosco.vagas.com.br/editoragloboeradio/oportunidades',
            ],

            'vagas-com' => [
                'name' => 'Vagas.com',
                'url' => 'https://trabalheconosco.vagas.com.br/vagas',
            ],

            // Portal oficial da Synchro na plataforma VAGAS.com.
            'synchro' => [
                'name' => 'Synchro',
                'url' => 'https://trabalheconosco.vagas.com.br/synchro/oportunidades',
            ],

            // Portal oficial de oportunidades da RSI Informática na plataforma VAGAS.com.
            'rsi-informatica' => [
                'name' => 'RSI Informática',
                'url' => 'https://trabalheconosco.vagas.com.br/rsi-informatica/oportunidades',
            ],

        ],
    ],
];
