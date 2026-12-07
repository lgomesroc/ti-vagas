<?php

return [
    // BambooHR publica listagem e detalhes JSON nas páginas públicas de carreiras.
    // Cadastre o slug do subdomínio de cada empresa em companies.
    'bamboohr' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 3000,
        'max_jobs_per_tenant' => 200,
        'request_delay_ms' => 150,
        'companies' => [
            // Exemplo: 'empresa' => ['name' => 'Empresa', 'slug' => 'empresa'],
        ],
    ],
];
