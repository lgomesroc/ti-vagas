<?php

return [
    // Coleta pública da categoria de Informática/TI; evita a rota de busca bloqueada.
    'empregos_com_br' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 5,
        'max_jobs' => 100,
    ],
];
