<?php

return [
    // Personio publica vagas por tenant em um feed XML público.
    // Empresas entram aqui somente após confirmação do subdomínio oficial.
    'personio' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 3000,
        'language' => 'pt',
        'companies' => [],
    ],
];
