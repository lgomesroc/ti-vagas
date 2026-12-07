<?php

return [
    'bne' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 3,
        'max_jobs' => 250,
        'initial_lookback_days' => 60,
        'request_delay_ms' => 200,
        'terms' => [
            'desenvolvedor',
            'programador',
            'analista de sistemas',
            'analista de suporte',
            'suporte técnico',
            'infraestrutura de TI',
            'redes de computadores',
            'estágio em tecnologia',
            'qa',
        ],
    ],
];
