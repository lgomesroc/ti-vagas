<?php

return [
    // ATS Senior HCM: portais públicos do Portal do Candidato / Portal de Talentos.
    'senior_hcm' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'companies' => [
            'esporte-clube-bahia' => [
                'name' => 'Esporte Clube Bahia SAF',
                'url' => 'https://platform.senior.com.br/hcmrs/hcm/curriculo/?tenant=esporteclubebahiacombr&tenantdomain=esporteclubebahia.com.br#!/vacancies/list',
            ],
        ],
    ],
];
