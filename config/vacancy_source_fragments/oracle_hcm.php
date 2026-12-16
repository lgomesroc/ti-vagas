<?php

return [
    'oracle_hcm' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 1000,

        'companies' => [
            'uber' => [
                'base_url' => 'https://iaziqy.fa.ocs.oraclecloud.com',
                'site_number' => 'CX_1',
                'site_name' => 'UberCareers',
                'name' => 'Uber',
            ],

            'dell' => [
                'base_url' => 'https://iawmqy.fa.ocs.oraclecloud.com',
                'site_number' => 'careers',
                'site_name' => 'careers',
                'name' => 'Dell Technologies',
            ],

            'picpay' => [
                'base_url' => 'https://epdm.fa.la1.oraclecloud.com',
                'site_number' => 'PicPay',
                'site_name' => 'PicPay',
                'name' => 'PicPay',
            ],

            'oracle' => [
                'base_url' => 'https://eeho.fa.us2.oraclecloud.com',
                'site_number' => 'jobsearch',
                'site_name' => 'jobsearch',
                'name' => 'Oracle',
            ],

            'magalu' => [
                'base_url' => 'https://iaaywd.fa.ocs.oraclecloud.com',
                'site_number' => 'CX_1',
                'site_name' => 'CX_1',
                'name' => 'Magalu',
            ],

                    // Portal oficial de carreiras da Nokia (Oracle Cloud HCM).
            'nokia' => [
                'base_url' => 'https://fa-evmr-saasfaprod1.fa.ocs.oraclecloud.com',
                'site_number' => 'CX_1',
                'site_name' => 'CX_1',
                'name' => 'Nokia',
            ],

            'cyncly' => [
                'base_url' => 'https://fa-ewdg-saasfaprod1.fa.ocs.oraclecloud.com',
                'site_number' => 'CynclyJobs',
                'site_name' => 'CynclyJobs',
                'name' => 'Cyncly (Promob)',
            ],
],
    ],
];
