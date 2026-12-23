<?php

return [
    'pandape' => [
        'ca_bundle' => env(
            'PANDAPE_CA_BUNDLE',
            env('VACANCY_CA_BUNDLE')
        ),
        'max_pages' => 100,

        'companies' => [
            'capitanigroup' => [
                'name' => 'Capitani Group',
                'url' => 'https://capitanigroup.pandape.infojobs.com.br/',
            ],
            'fiesc' => [
                'name' => 'FIESC',
                'url' => 'https://fiesc.pandape.infojobs.com.br/',
            ],
            'sonda' => [
                'name' => 'SONDA IT',
                'url' => 'https://sondait.pandape.infojobs.com.br/',
            ],
            'adecco' => [
                'name' => 'Adecco',
                'url' => 'https://adecco.pandape.infojobs.com.br/',
            ],
            'catho' => [
                'name' => 'Catho',
                'url' => 'https://catho.pandape.infojobs.com.br/',
            ],
            'inklua' => [
                'name' => 'Inklua',
                'url' => 'https://inklua.pandape.infojobs.com.br/',
            ],
            'minsaitbrasil' => [
                'name' => 'Minsait Brasil',
                'url' => 'https://minsaitbrasil.pandape.infojobs.com.br/',
            ],
            '3am' => [
                'name' => '3AM IT Services',
                'url' => 'https://3amitservices.pandape.infojobs.com.br/',
            ],
            'aec' => [
                'name' => 'AeC',
                'url' => 'https://aec.pandape.infojobs.com.br/',
            ],

            'sodexo-interno' => [
                'name' => 'Sodexo — Corporativo',
                'url' => 'https://sodexointerno.pandape.infojobs.com.br/',
            ],
            'sodexo-operacao' => [
                'name' => 'Sodexo — Operações',
                'url' => 'https://sodexoonsiteoperacao.pandape.infojobs.com.br/',
            ],
            'sodexo-administrativo' => [
                'name' => 'Sodexo — Administrativo',
                'url' => 'https://sodexoonsiteadministrativo.pandape.infojobs.com.br/',
            ],

            'ik' => [
                'name' => 'iK Ecossistema da Inovação',
                'url' => 'https://ik.pandape.infojobs.com.br/',
            ],

            'ilhaservicetecnologia' => [
                'name' => 'Ilha Service Tecnologia',
                'url' => 'https://ilhaservicetecnologia.pandape.infojobs.com.br/',
            ],

            'animaeducacao' => [
                'name' => 'Ânima Educação',
                'url' => 'https://animaeducacao.pandape.infojobs.com.br/',
            ],

            'tivit' => [
                'name' => 'TIVIT',
                'url' => 'https://tivitalmavivagroup.pandape.infojobs.com.br/',
            ],

            'dxc-technology' => [
                'name' => 'DXC Technology',
                'url' => 'https://dxctechnology.pandape.infojobs.com.br/',
            ],

            '3corp-technology' => [
                'name' => '3CORP Technology',
                'url' => 'https://3corptechnology.pandape.infojobs.com.br/',
            ],

            // Painel compartilhado da Crefisa e empresas parceiras; não representa vagas exclusivas da Crefisa.
            'crefisa-e-parceiras' => [
                'name' => 'Crefisa e empresas parceiras',
                'url' => 'https://crefisaeempresasparceiras.pandape.infojobs.com.br/',
            ],

            'corinthians' => [
                'name' => 'Sport Club Corinthians Paulista',
                'url' => 'https://sccorinthians.pandape.infojobs.com.br/',
            ],

            'internacional' => [
                'name' => 'Sport Club Internacional',
                'url' => 'https://internacional.pandape.infojobs.com.br/',
            ],
            // Portal de vagas da Americanas para lojas e centros de distribuição.
            'americanas-sa' => [
                'name' => 'Americanas - Lojas e Centros de Distribuição',
                'url' => 'https://americanas-sa.pandape.infojobs.com.br/',
            ],
            // Portal oficial da Ewave do Brasil no Pandapé.
            'ewave' => [
                'name' => 'Ewave do Brasil',
                'url' => 'https://ewavedobrasil.pandape.infojobs.com.br/',
            ],
                    'tembici' => [
                'name' => 'Tembici',
                'url' => 'https://tembici.pandape.infojobs.com.br/',
                'technology_only' => true,
            ],
            'mobly' => [
                'name' => 'Mobly',
                'url' => 'https://mobly.pandape.infojobs.com.br/',
                'technology_only' => true,
            ],
            // Portal ativo da Prosegur no Pandapé; a empresa também mantém
            // um portal corporativo de carreiras em SelectMinds.
            // Portal oficial de carreiras da Lojas Marisa no Pandapé.
            'lojasmarisa' => [
                'name' => 'Lojas Marisa',
                'url' => 'https://lojasmarisa.pandape.infojobs.com.br/',
            ],
            'prosegur' => [
                'name' => 'Prosegur',
                'url' => 'https://prosegur.pandape.infojobs.com.br/',
            ],

            // Canal oficial do Grupo Limber. Após a aquisição da Cybersul,
            // acompanhar oportunidades pelo painel do grupo para evitar duplicar a mesma fonte.
            'grupo-limber' => [
                'name' => 'Grupo Limber Software',
                'url' => 'https://grupolimber.pandape.infojobs.com.br/',
                'technology_only' => true,
            ],
            // Portal oficial de carreiras da Mundivox Communications no Pandapé.
            'mundivox' => [
                'name' => 'Mundivox Communications',
                'url' => 'https://mundivoxcommunications.pandape.infojobs.com.br/',
            ],
],
    ],
];
