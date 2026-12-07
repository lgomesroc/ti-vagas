<?php

return [
    'teamtailor' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'abgi' => [
                'name' => 'ABGi Consulting',
                'feed_url' => 'https://jobs.abgi-consulting.com/jobs.rss',
            ],
            'amanco-wavin' => [
                'name' => 'Amanco Wavin',
                'feed_url' => 'https://careers.wavin.com/jobs.rss',
            ],
            'keyrus' => [
                'name' => 'Keyrus Brazil',
                'feed_url' => 'https://jobs.keyrus.com.br/jobs.rss',
            ],
        ],
    ],
];
