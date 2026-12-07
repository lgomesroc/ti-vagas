<?php

return [
    'trakstar_hire' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 3000,

        'companies' => [
            // Cheesecake Labs usa o feed RSS público do Trakstar Hire.
            'cheesecakelabs' => [
                'name' => 'Cheesecake Labs',
                'feed_url' => 'https://cheesecakelabs.hire.trakstar.com/jobfeeds/cheesecakelabs',
            ],
        ],
    ],
];
