<?php

return [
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
            ],

            'avanade' => [
                'host' => 'accenture.wd103.myworkdayjobs.com',
                'tenant' => 'accenture',
                'site' => 'AvanadeCareers',
                'locale' => 'pt-BR',
                'name' => 'Avanade',
            ],

            'kyndryl' => [
                'host' => 'kyndryl.wd5.myworkdayjobs.com',
                'tenant' => 'kyndryl',
                'site' => 'KyndrylProfessionalCareers',
                'locale' => 'en-US',
                'name' => 'Kyndryl',
            ],

            'capital-group' => [
                'host' => 'capgroup.wd1.myworkdayjobs.com',
                'tenant' => 'capgroup',
                'site' => 'capitalgroupcareers',
                'locale' => 'en-US',
                'name' => 'Capital Group',
            ],

            'mars' => [
                'host' => 'mars.wd3.myworkdayjobs.com',
                'tenant' => 'mars',
                'site' => 'External',
                'locale' => 'pt-BR',
                'name' => 'Mars',
            ],

            // Pismo publica suas vagas no Workday da Visa; o filtro evita importar vagas corporativas da Visa.
            'pismo' => [
                'host' => 'visa.wd5.myworkdayjobs.com',
                'tenant' => 'visa',
                'site' => 'Visa',
                'locale' => 'en-US',
                'name' => 'Pismo',
                'company_filter' => 'Pismo',
            ],

            // Portal oficial de carreiras da Topcon Positioning (Workday).
            'topcon' => [
                'host' => 'topcon.wd1.myworkdayjobs.com',
                'tenant' => 'topcon',
                'site' => 'TopconPositioningCareers',
                'locale' => 'pt-BR',
                'name' => 'Topcon',
            ],
            // Portal oficial de carreiras da Johnson & Johnson (Workday).
            'johnson-and-johnson' => [
                'host' => 'jj.wd5.myworkdayjobs.com',
                'tenant' => 'jj',
                'site' => 'JJ',
                'locale' => 'en-US',
                'name' => 'Johnson & Johnson',
            ],

            // Portal oficial de carreiras da GE Aerospace no Workday.
            'ge-aerospace' => [
                'host' => 'geaerospace.wd5.myworkdayjobs.com',
                'tenant' => 'geaerospace',
                'site' => 'GE_ExternalSite',
                'locale' => 'pt-BR',
                'name' => 'GE Aerospace',
            ],

            // Portal oficial de carreiras da GE Vernova no Workday.
            'ge-vernova' => [
                'host' => 'gevernova.wd5.myworkdayjobs.com',
                'tenant' => 'gevernova',
                'site' => 'Vernova_ExternalSite',
                'locale' => 'pt-BR',
                'name' => 'GE Vernova',
            ],

            // Portal oficial de carreiras da Edenred Brasil (Workday).
            'edenred' => [
                'host' => 'wd3.myworkdaysite.com',
                'tenant' => 'edenpeople',
                'site' => 'Edenred_Careers',
                'locale' => 'pt-BR',
                'name' => 'Edenred',
            ],

            // Portal oficial de carreiras da Toyota do Brasil (Workday).
            'toyota' => [
                'host' => 'toyota.wd503.myworkdayjobs.com',
                'tenant' => 'toyota',
                'site' => 'TLAC',
                'locale' => 'pt-BR',
                'name' => 'Toyota do Brasil',
            ],

            // Portal global de carreiras da Brink's, com oportunidades brasileiras recentes.
            'brinks' => [
                'host' => 'brinks.wd5.myworkdayjobs.com',
                'tenant' => 'brinks',
                'site' => 'BrinksGlobalCareers',
                'locale' => 'pt-BR',
                'name' => "Brink's Brasil",
            ],

            // Portal oficial de carreiras da Electrolux Group no Workday.
            'electrolux' => [
                'host' => 'electrolux.wd3.myworkdayjobs.com',
                'tenant' => 'electrolux',
                'site' => 'ElectroluxCareerSite',
                'locale' => 'pt-BR',
                'name' => 'Electrolux',
            ],

            // Portal oficial de carreiras da Kantar Insights no Workday.
            'kantar-insights' => [
                'host' => 'kantar.wd3.myworkdayjobs.com',
                'tenant' => 'kantar',
                'site' => 'KANTAR',
                'locale' => 'pt-BR',
                'name' => 'Insights by Kantar',
            ],


        ],
    ],
];
