<?php

return [
    // Rippling expõe listagem e detalhes de vagas em endpoints públicos JSON.
    // Cadastre somente tenants cujo portal oficial seja ats.rippling.com/{slug}/jobs.
    'rippling' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 3000,
        'max_jobs_per_tenant' => 200,
        'page_size' => 100,
        'request_delay_ms' => 150,
        'companies' => [],
    ],
];
