<?php

return [
    'greenhouse' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),

        'companies' => [
            'vtex' => 'VTEX',
            'hotmartcareersbr' => 'Hotmart',
            'capco' => 'Capco',
            'quintoandar' => 'QuintoAndar',
            'ebanx' => 'EBANX',
            'sezzle' => 'Sezzle',
            'c6bank' => 'C6 Bank',
            'gympass' => 'Wellhub',
            'jusbrasil' => 'Jusbrasil',
            'systemiq' => 'Systemiq',
            'stone' => 'Stone',
            'blip-global' => 'Blip',
            'xpinc' => 'XP Inc.',
            'elo' => 'Elo Serviços S.A.',
            'inter' => 'Banco Inter',
            'bancopan' => 'Banco PAN',
            'ifoodcarreiras' => 'iFood',
            'agibank' => 'Agibank',
            'knowbe4' => 'KnowBe4',
            'incognia' => 'Incognia',
            'zupinnovation' => 'Zup Innovation',
            'rocketchat' => 'Rocket.Chat',
            'agilize' => 'Agilize',

        ],
    ],

    'sensedia' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
    ],

    'google_careers' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 5,
        'max_jobs' => 150,
        'base_url' => 'https://www.google.com/about/careers/applications/jobs/results',
    ],

    'workday' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'hostgator' => [
                'host' => 'web.wd1.myworkdayjobs.com',
                'tenant' => 'hostgator',
                'site' => 'HostGator',
                'locale' => 'pt-BR',
                'name' => 'HostGator',
            ],

            'natura' => [
                'host' => 'natura.wd501.myworkdayjobs.com',
                'tenant' => 'natura',
                'site' => 'NaturaCarreiras',
                'locale' => 'pt-BR',
                'name' => 'Natura',
            ],

            'pwc' => [
                'host' => 'pwc.wd3.myworkdayjobs.com',
                'tenant' => 'pwc',
                'site' => 'Global_Experienced_Careers',
                'locale' => 'pt-BR',
                'name' => 'PwC',
            ],

            'abcfitness' => [
                'host' => 'abcfinancial.wd5.myworkdayjobs.com',
                'tenant' => 'abcfinancial',
                'site' => 'ABCFinancialServices',
                'locale' => '',
                'name' => 'ABC Fitness',
            ],

            'unilever' => [
                'host' => 'unilever.wd3.myworkdayjobs.com',
                'tenant' => 'unilever',
                'site' => 'Unilever_Experienced_Professionals',
                'locale' => 'en-US',
                'name' => 'Unilever',
            ],

            'thomson-reuters' => [
                'host' => 'thomsonreuters.wd5.myworkdayjobs.com',
                'tenant' => 'thomsonreuters',
                'site' => 'External_Career_Site',
                'locale' => 'pt-BR',
                'name' => 'Thomson Reuters',