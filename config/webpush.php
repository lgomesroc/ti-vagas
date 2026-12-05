<?php

return [
    // Par de chaves VAPID (gere com `php artisan push:vapid-keys`).
    // Sem as três variáveis o recurso fica desligado e o portal funciona normalmente.
    'public_key' => env('VAPID_PUBLIC_KEY'),
    'private_key' => env('VAPID_PRIVATE_KEY'),
    'subject' => env('VAPID_SUBJECT'),

    // Serviços de push aceitos. Impede que o servidor envie requisições a
    // endereços arbitrários informados por quem se inscreve.
    'allowed_hosts' => [
        'fcm.googleapis.com',
        '*.push.services.mozilla.com',
        '*.push.apple.com',
        '*.notify.windows.com',
    ],

    // Intervalo mínimo entre duas notificações para o mesmo aparelho.
    'min_interval_hours' => (int) env('PUSH_MIN_INTERVAL_HOURS', 6),

    // Uma vaga só gera aviso se entrou no portal e foi publicada há pouco tempo.
    'import_window_hours' => (int) env('PUSH_IMPORT_WINDOW_HOURS', 48),
    'max_publication_age_days' => (int) env('PUSH_MAX_PUBLICATION_AGE_DAYS', 3),

    // Região sem confirmação há mais que isso volta a valer só para remotas.
    'location_valid_days' => (int) env('PUSH_LOCATION_VALID_DAYS', 30),

    // Falhas seguidas de entrega antes de descartar a inscrição.
    'max_failures' => 10,
];
