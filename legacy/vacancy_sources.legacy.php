<?php

/*
|--------------------------------------------------------------------------
| ARQUIVO LEGADO — NÃO É USADO PELA APLICAÇÃO
|--------------------------------------------------------------------------
|
| Este era o antigo `config/vacancy_sources.php` (monolítico, ~3.300 linhas).
| Ele foi mantido aqui, intacto, apenas como backup / plano B.
|
| Estado atual
| ------------
| - A configuração das fontes agora vive em `config/vacancy_source_fragments/`,
|   um arquivo por fonte (gupy.php, inhire.php, greenhouse.php, ...).
| - O novo `config/vacancy_sources.php` é só um carregador que compõe esses
|   fragmentos; o nome da config (`config('vacancy_sources.gupy...')`) não mudou.
| - Este arquivo fica FORA de `config/` de propósito: o Laravel carrega tudo que
|   estiver em `config/` (inclusive subpastas), e este não deve ser carregado.
| - Nada em `app/`, `routes/`, `bootstrap/`, `config/` ou `tests/` referencia
|   este arquivo. Ele é apenas um retrato congelado do estado no momento da
|   migração (fragmentos e este arquivo eram idênticos, fonte a fonte).
|
| NÃO edite este arquivo para mudar fontes. Altere o fragmento correspondente.
| Atenção: como ele é congelado, fontes adicionadas/alteradas nos fragmentos
| depois da migração NÃO aparecem aqui; um rollback perderia essas mudanças.
|
| Como voltar atrás (rollback)
| ----------------------------
|   1. git mv config/vacancy_sources.php config/vacancy_sources.loader.php.bak
|   2. git mv legacy/vacancy_sources.legacy.php config/vacancy_sources.php
|   3. php artisan config:clear
|
| (Se houver `config:cache` em uso, rode `php artisan config:cache` de novo.)
|
| Este arquivo só deve ser apagado numa decisão explícita, depois de a
| transição estar validada em produção.
|
*/

return [
    'greenhouse' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),

        'companies' => [
            'vtex' => 'VTEX',
            'hotmartcareersbr' => 'Hotmart',
            'capco' => 'Capco',
            'quintoandar' => 'QuintoAndar',
            'ebanx' => 'EBANX',
            'sezzle' => 'Sezzle',
            'c6bank' => 'C6 Bank',
            'gympass' => 'Wellhub',
            'jusbrasil' => 'Jusbrasil',
            'systemiq' => 'Systemiq',
            'stone' => 'Stone',
            'blip-global' => 'Blip',
            'xpinc' => 'XP Inc.',
            'elo' => 'Elo Serviços S.A.',
            'inter' => 'Banco Inter',
            'bancopan' => 'Banco PAN',
            'ifoodcarreiras' => 'iFood',
            'agibank' => 'Agibank',
            'knowbe4' => 'KnowBe4',
            'incognia' => 'Incognia',
            'zupinnovation' => 'Zup Innovation',
            'rocketchat' => 'Rocket.Chat',
            'agilize' => 'Agilize',
            'getnet' => 'Getnet',
            'caylent' => 'Caylent',
            'inflect' => 'Inflect',
            'atoms' => 'Atoms',
            'twilio' => 'Twilio',
            'databricks' => 'Databricks',
            'podium81' => 'Podium',
            'exadelinc' => 'Exadel',
            'arcoeducacao' => 'Arco Educação',
            'platformscience' => 'Platform Science',
            'toradex' => 'Toradex',
            'wildlifestudios' => 'Wildlife Studios',
            'arenaim' => 'Arena.im',
            'enforce' => 'Enforce',
            'alvys' => 'Alvys',
            'arqia' => 'Arqia',
            'finnapp' => 'FINN',
            'oliverbrazil' => 'OLIVER Brasil',
            'rdstation' => 'RD Station',
            'boldmetrics' => 'Bold Metrics',
            'vitta' => 'Vitta',
            'ilia' => 'ília',
            'trinks' => 'Trinks',
            'gitlab' => 'GitLab',
                    'unicredbr' => [
                'name' => 'Unicred',
                'url' => 'https://unicredbr.gupy.io/',
                'technology_only' => true,
            ],
            'cresolcarreiras' => [
                'name' => 'Cresol',
                'url' => 'https://cresolcarreiras.gupy.io/',
                'technology_only' => true,
            ],
            'trescon' => [
                'name' => '3CON',
                'url' => 'https://trescon.gupy.io/',
                'technology_only' => true,
            ],
            'contasimples' => [
                'name' => 'Conta Simples',
                'url' => 'https://contasimples.gupy.io/',
                'technology_only' => true,
            ],
            'clinicorp' => [
                'name' => 'Clinicorp',
                'url' => 'https://clinicorp.gupy.io/',
                'technology_only' => true,
            ],
            'pagaleve' => [
                'name' => 'Pagaleve',
                'url' => 'https://pagaleve.gupy.io/',
                'technology_only' => true,
            ],
            'tecnofit' => [
                'name' => 'Tecnofit',
                'url' => 'https://tecnofit.gupy.io/',
                'technology_only' => true,
            ],
            'viaflow' => [
                'name' => 'Viaflow',
                'url' => 'https://viaflow.gupy.io/',
                'technology_only' => true,
            ],
            'time-now' => [
                'name' => 'Timenow',
                'url' => 'https://time-now.gupy.io/',
                'technology_only' => true,
            ],
            'randoncorp' => [
                'name' => 'Randoncorp',
                'url' => 'https://randoncorp.gupy.io/',
                'technology_only' => true,
            ],
            'gruposeb' => [
                'name' => 'Grupo SEB',
                'url' => 'https://gruposeb.gupy.io/',
                'technology_only' => true,
            ],
            'ccee' => [
                'name' => 'CCEE',
                'url' => 'https://ccee.gupy.io/',
                'technology_only' => true,
            ],
            'corporativogrupocasasbahia' => [
                'name' => 'Grupo Casas Bahia — Corporativo',
                'url' => 'https://corporativogrupocasasbahia.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial de carreiras da Solutis na InHire.
            'solutis' => [
                'name' => 'Solutis',
                'tenant' => 'solutis',
                'url' => 'https://solutis.inhire.app/vagas',
            ],
            // Portal oficial de carreiras do Rank (antigo RankMyApp) na InHire.
            'rankmyapp' => [
                'name' => 'Rank (RankMyApp)',
                'tenant' => 'rankmyapp',
                'url' => 'https://rankmyapp.inhire.app/vagas',
            ],
],
    ],

    'sensedia' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
    ],

    'google_careers' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 5,
        'max_jobs' => 150,
        'base_url' => 'https://www.google.com/about/careers/applications/jobs/results',
    ],

    'workday' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'hostgator' => [
                'host' => 'web.wd1.myworkdayjobs.com',
                'tenant' => 'hostgator',
                'site' => 'HostGator',
                'locale' => 'pt-BR',
                'name' => 'HostGator',
            ],

            'natura' => [
                'host' => 'natura.wd501.myworkdayjobs.com',
                'tenant' => 'natura',
                'site' => 'NaturaCarreiras',
                'locale' => 'pt-BR',
                'name' => 'Natura',
            ],

            'pwc' => [
                'host' => 'pwc.wd3.myworkdayjobs.com',
                'tenant' => 'pwc',
                'site' => 'Global_Experienced_Careers',
                'locale' => 'pt-BR',
                'name' => 'PwC',
            ],

            'abcfitness' => [
                'host' => 'abcfinancial.wd5.myworkdayjobs.com',
                'tenant' => 'abcfinancial',
                'site' => 'ABCFinancialServices',
                'locale' => '',
                'name' => 'ABC Fitness',
            ],

            'unilever' => [
                'host' => 'unilever.wd3.myworkdayjobs.com',
                'tenant' => 'unilever',
                'site' => 'Unilever_Experienced_Professionals',
                'locale' => 'en-US',
                'name' => 'Unilever',
            ],

            'thomson-reuters' => [
                'host' => 'thomsonreuters.wd5.myworkdayjobs.com',
                'tenant' => 'thomsonreuters',
                'site' => 'External_Career_Site',
                'locale' => 'pt-BR',
                'name' => 'Thomson Reuters',
            ],

            'avanade' => [
                'host' => 'accenture.wd103.myworkdayjobs.com',
                'tenant' => 'accenture',
                'site' => 'AvanadeCareers',
                'locale' => 'pt-BR',
                'name' => 'Avanade',
            ],

            'kyndryl' => [
                'host' => 'kyndryl.wd5.myworkdayjobs.com',
                'tenant' => 'kyndryl',
                'site' => 'KyndrylProfessionalCareers',
                'locale' => 'en-US',
                'name' => 'Kyndryl',
            ],

            'capital-group' => [
                'host' => 'capgroup.wd1.myworkdayjobs.com',
                'tenant' => 'capgroup',
                'site' => 'capitalgroupcareers',
                'locale' => 'en-US',
                'name' => 'Capital Group',
            ],

            'mars' => [
                'host' => 'mars.wd3.myworkdayjobs.com',
                'tenant' => 'mars',
                'site' => 'External',
                'locale' => 'pt-BR',
                'name' => 'Mars',
            ],

            // Pismo publica suas vagas no Workday da Visa; o filtro evita importar vagas corporativas da Visa.
            'pismo' => [
                'host' => 'visa.wd5.myworkdayjobs.com',
                'tenant' => 'visa',
                'site' => 'Visa',
                'locale' => 'en-US',
                'name' => 'Pismo',
                'company_filter' => 'Pismo',
            ],

            // Portal oficial de carreiras da Topcon Positioning (Workday).
            'topcon' => [
                'host' => 'topcon.wd1.myworkdayjobs.com',
                'tenant' => 'topcon',
                'site' => 'TopconPositioningCareers',
                'locale' => 'pt-BR',
                'name' => 'Topcon',
            ],
            // Portal oficial de carreiras da Johnson & Johnson (Workday).
            'johnson-and-johnson' => [
                'host' => 'jj.wd5.myworkdayjobs.com',
                'tenant' => 'jj',
                'site' => 'JJ',
                'locale' => 'en-US',
                'name' => 'Johnson & Johnson',
            ],


            // Portal oficial de carreiras da Electrolux Group no Workday.
            'electrolux' => [
                'host' => 'electrolux.wd3.myworkdayjobs.com',
                'tenant' => 'electrolux',
                'site' => 'ElectroluxCareerSite',
                'locale' => 'pt-BR',
                'name' => 'Electrolux',
            ],

        ],
    ],

    'lever' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'ciandt' => [
                'name' => 'CI&T',
                'region' => 'global',
            ],
            'swile' => [
                'name' => 'Swile',
                'region' => 'global',
            ],
            'tryjeeves' => [
                'name' => 'Jeeves',
                'region' => 'global',
            ],
            'Ubiminds' => [
                'name' => 'Ubiminds',
                'region' => 'global',
            ],
            'oowlish' => [
                'name' => 'Oowlish',
                'region' => 'global',
            ],
            'Flex' => [
                'name' => 'Flex',
                'region' => 'global',
            ],
            'bv' => [
                'name' => 'Banco BV',
                'region' => 'global',
            ],
            'bluelightconsulting' => [
                'name' => 'Bluelight Consulting',
                'region' => 'global',
            ],
        ],
    ],

    'ozy' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,
    ],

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

    'breezy_hr' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 100,

        'companies' => [
            // Cadastre aqui cada tenant público no formato https://{slug}.breezy.hr.
        ],
    ],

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

    // Personio publica vagas por tenant em um feed XML público.
    // Empresas entram aqui somente após confirmação do subdomínio oficial.
    'personio' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 3000,
        'language' => 'pt',
        'companies' => [],
    ],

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

    'workable' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'recargapay' => [
                'name' => 'RecargaPay',
            ],
            'workana-premium' => [
                'name' => 'Workana',
            ],
            // Portal oficial de carreiras da BigDataCorp publicado no Workable.
            'bigdatacorp' => [
                'name' => 'BigDataCorp',
            ],
            // Portal oficial da Loggi no Workable.
            'loggi' => [
                'name' => 'Loggi',
            ],
        ],
    ],

    'inhire' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs_per_tenant' => 200,
        'max_jobs_total' => 3000,
        'request_delay_ms' => 150,
        'companies' => [
            // Portais oficiais confirmados da PM3 e da Unitech.
            'pm3' => [
                'name' => 'PM3',
                'tenant' => 'pm3',
                'url' => 'https://carreira.inhire.com.br/carreiras/pm3/',
            ],
            'unitech' => [
                'name' => 'Unitech',
                'tenant' => 'unitech',
                'url' => 'https://carreira.inhire.com.br/carreiras/unitech/',
            ],
            // Portal oficial de carreiras da Movecta na InHire.
            'movecta' => [
                'name' => 'Movecta',
                'tenant' => 'movecta',
                'url' => 'https://carreira.inhire.com.br/carreiras-movecta/',
            ],
            // Portais oficiais confirmados da Insider Store, CSP Tech e Quero Passagem.
            'insiderstore' => [
                'name' => 'Insider Store',
                'tenant' => 'insiderstore',
                'url' => 'https://carreira.inhire.com.br/carreiras-insider-store/',
            ],
            'csptech' => [
                'name' => 'CSP Tech',
                'tenant' => 'csptech',
                'url' => 'https://csptech.inhire.app/vagas',
            ],
            'queropassagem' => [
                'name' => 'Quero Passagem',
                'tenant' => 'queropassagem',
                'url' => 'https://carreira.inhire.com.br/carreiras/queropassagem/',
            ],
            // Cadastro modular da empresa para a futura composição das fontes.
            'premiersoft' => [
                'name' => 'Premiersoft',
                'tenant' => 'premiersoft',
                'url' => 'https://premiersoft.inhire.app',
            ],
            // Portal oficial de carreiras da Raro Labs na InHire.
            'raro-labs' => [
                'name' => 'Raro Labs',
                'tenant' => 'raro-labs',
                'url' => 'https://carreira.inhire.com.br/raro-labs',
            ],
            // Portal oficial de carreiras da NTConsult na InHire.
            'ntconsult' => [
                'name' => 'NTConsult',
                'tenant' => 'ntconsult',
                'url' => 'https://ntconsult.inhire.app',
            ],
            // Portal oficial de carreiras da Estapar na InHire.
            'estapar' => [
                'name' => 'Estapar',
                'tenant' => 'estapar',
                'url' => 'https://carreira.inhire.com.br/carreiras/estapar/',
            ],
            // Portal oficial de carreiras da Skopia Digital na InHire.
            'skopia-digital' => [
                'name' => 'Skopia Digital',
                'tenant' => 'skopia-digital',
                'url' => 'https://carreira.inhire.com.br/carreiras/skopia-digital/',
            ],
            // Portal oficial de carreiras da MJV Technology & Innovation na InHire.
            'mjv' => [
                'name' => 'MJV Technology & Innovation',
                'tenant' => 'mjv',
                'url' => 'https://mjv.inhire.app/vagas',
            ],
            // Portal oficial de carreiras da Prime Control na InHire.
            'primecontrol' => [
                'name' => 'Prime Control',
                'tenant' => 'primecontrol',
                'url' => 'https://carreira.inhire.com.br/carreiras/primecontrol',
            ],
            // Portal oficial de carreiras da TQI na InHire.
            'tqi' => [
                'name' => 'TQI',
                'tenant' => 'tqi',
                'url' => 'https://tqi.inhire.app/vagas',
            ],
            // Portal oficial de carreiras da Zallpy Digital na InHire.
            'zallpy' => [
                'name' => 'Zallpy Digital',
                'tenant' => 'zallpy',
                'url' => 'https://carreira.inhire.com.br/carreiras-zallpy/',
            ],
            // Portal oficial de carreiras da DB1 Group na InHire.
            'db1' => [
                'name' => 'DB1 Group',
                'tenant' => 'db1',
                'url' => 'https://carreira.inhire.com.br/carreiras/db1/',
            ],
            // Portal oficial de carreiras da Brasoftware na InHire.
            'brasoftware' => [
                'name' => 'Brasoftware',
                'tenant' => 'brasoftware',
                'url' => 'https://carreira.inhire.com.br/carreiras/brasoftware/',
            ],
            // Portal oficial de carreiras da Azos na InHire.
            'azos' => [
                'name' => 'Azos',
                'tenant' => 'azos',
                'url' => 'https://carreira.inhire.com.br/carreiras-azos/',
            ],
            // Portal oficial de carreiras da Outsera na InHire.
            'outsera' => [
                'name' => 'Outsera',
                'tenant' => 'outsera',
                'url' => 'https://carreira.inhire.com.br/carreiras/outsera/',
            ],
            // Portais oficiais de carreira das empresas InHire.
            'monest' => [
                'name' => 'Monest',
                'tenant' => 'monest',
                'url' => 'https://carreira.inhire.com.br/carreiras/monest/',
            ],
            'contabilizei' => [
                'name' => 'Contabilizei',
                'tenant' => 'contabilizei',
                'url' => 'https://carreira.inhire.com.br/carreiras/contabilizei/',
            ],
            'tempest' => [
                'name' => 'Tempest Security Intelligence',
                'tenant' => 'tempest',
                'url' => 'https://carreira.inhire.com.br/carreiras/tempest/',
            ],
            'cappta' => [
                'name' => 'Cappta',
                'tenant' => 'cappta',
                'url' => 'https://carreira.inhire.com.br/carreiras/cappta/',
            ],
            'brivia' => [
                'name' => 'Brivia',
                'tenant' => 'brivia',
                'url' => 'https://carreira.inhire.com.br/carreiras/brivia/',
            ],
            // Portal oficial de carreiras da AMcom na InHire.
            'amcom' => [
                'name' => 'AMcom',
                'tenant' => 'amcom',
                'url' => 'https://carreira.inhire.com.br/carreiras-amcom/',
            ],
            // Portal oficial de carreiras da Essence IT na InHire.
            'essenceit' => [
                'name' => 'Essence IT',
                'tenant' => 'essenceit',
                'url' => 'https://carreira.inhire.com.br/carreiras/essenceit/',
            ],
            // Portal oficial de carreiras da OSBR na InHire.
            'osbr' => [
                'name' => 'OSBR',
                'tenant' => 'osbr',
                'url' => 'https://carreira.inhire.com.br/carreiras/osbr/',
            ],
            // Portal oficial de carreiras da weme na InHire.
            'weme' => [
                'name' => 'weme',
                'tenant' => 'weme',
                'url' => 'https://carreira.inhire.com.br/carreiras-weme/',
            ],
            // Portal oficial de carreiras da Orangefox na InHire.
            'orangefox' => [
                'name' => 'Orangefox',
                'tenant' => 'orangefox',
                'url' => 'https://carreira.inhire.com.br/carreiras/orangefox/',
            ],
            // Portal oficial de carreiras da Dati na InHire.
            'dati' => [
                'name' => 'Dati',
                'tenant' => 'dati',
                'url' => 'https://carreira.inhire.com.br/carreiras/dati/',
            ],
            // Portal oficial de carreiras da Lampp-it na InHire.
            'lampp-it' => [
                'name' => 'Lampp-it',
                'tenant' => 'lampp-it',
                'url' => 'https://carreira.inhire.com.br/carreiras-lampp-it/',
            ],
            // Portal oficial de carreiras da Rock Encantech na InHire.
            'rockencantech' => [
                'name' => 'Rock Encantech',
                'tenant' => 'rockencantech',
                'url' => 'https://carreira.inhire.com.br/carreiras/rockencantech/',
            ],
            // Portal oficial de carreiras da Certta na InHire.
            'certta' => [
                'name' => 'Certta',
                'tenant' => 'certta',
                'url' => 'https://carreira.inhire.com.br/carreiras/certta/',
            ],
            // Portal oficial de carreiras da Hubla na InHire.
            'hubla' => [
                'name' => 'Hubla',
                'tenant' => 'hubla',
                'url' => 'https://carreira.inhire.com.br/carreiras/hubla/',
            ],
            // Portal oficial de carreiras da Equanimus na InHire.
            'equanimus' => [
                'name' => 'Equanimus',
                'tenant' => 'equanimus',
                'url' => 'https://carreira.inhire.com.br/carreiras/equanimus/',
            ],
            // Portal oficial de carreiras da SEK na InHire.
            'sek' => [
                'name' => 'SEK',
                'tenant' => 'sek',
                'url' => 'https://carreira.inhire.com.br/carreiras/sek/',
            ],
            // Portal oficial de carreiras da Elevor na InHire.
            'elevor' => [
                'name' => 'Elevor',
                'tenant' => 'elevor',
                'url' => 'https://carreira.inhire.com.br/carreiras/elevor/',
            ],
            // Portal oficial de carreiras da Méliuz na InHire.
            'meliuz' => [
                'name' => 'Méliuz',
                'tenant' => 'meliuz',
                'url' => 'https://carreira.inhire.com.br/carreiras/meliuz/',
            ],
            // Portal oficial de carreiras da Supercomm na InHire.
            'supercomm' => [
                'name' => 'Supercomm',
                'tenant' => 'supercomm',
                'url' => 'https://carreira.inhire.com.br/carreiras/supercomm/',
            ],
            // Portal oficial de carreiras da Vericode na InHire.
            'vericode' => [
                'name' => 'Vericode',
                'tenant' => 'vericode',
                'url' => 'https://carreira.inhire.com.br/carreiras/vericode/',
            ],
            // Portal oficial de carreiras da Amigo Tech na InHire.
            'amigotech' => [
                'name' => 'Amigo Tech',
                'tenant' => 'amigotech',
                'url' => 'https://carreira.inhire.com.br/carreiras/amigotech/',
            ],
            // Portal oficial de carreiras da CTC Tech na InHire.
            'ctctech' => [
                'name' => 'CTC Tech',
                'tenant' => 'ctctech',
                'url' => 'https://carreira.inhire.com.br/carreiras/ctctech/',
            ],
            // Portal oficial de carreiras da EcommIT na InHire.
            'ecommit' => [
                'name' => 'EcommIT',
                'tenant' => 'ecommit',
                'url' => 'https://carreira.inhire.com.br/carreiras/ecommit/',
            ],
            // Portais oficiais de carreiras confirmados na InHire.
            'celcoin' => [
                'name' => 'Celcoin',
                'tenant' => 'celcoin',
                'url' => 'https://carreira.inhire.com.br/carreiras/celcoin/',
            ],
            'luby' => [
                'name' => 'Luby',
                'tenant' => 'luby',
                'url' => 'https://carreira.inhire.com.br/carreiras-luby/',
            ],
            'gx2' => [
                'name' => 'GX2',
                'tenant' => 'gx2',
                'url' => 'https://carreira.inhire.com.br/carreiras-gx2/',
            ],
            'csu-digital' => [
                'name' => 'CSU Digital',
                'tenant' => 'csu',
                'url' => 'https://carreira.inhire.com.br/carreiras-csu-digital/',
            ],
            // Portal oficial de carreiras da Vinta Software na InHire.
            'vintasoftware' => [
                'name' => 'Vinta Software',
                'tenant' => 'vintasoftware',
                'url' => 'https://carreira.inhire.com.br/carreiras-vintasoftware/',
            ],
            // Portal oficial de carreiras da Listo na InHire.
            'listo' => [
                'name' => 'Listo',
                'tenant' => 'listo',
                'url' => 'https://carreira.inhire.com.br/carreiras-listo/',
            ],
            // Portais oficiais de carreiras confirmados na InHire.
            'liggatelecom' => [
                'name' => 'Ligga Telecom',
                'tenant' => 'liggatelecom',
                'url' => 'https://carreira.inhire.com.br/carreiras/liggatelecom',
            ],
            'imagemtecnologia' => [
                'name' => 'Imagem Tecnologia',
                'tenant' => 'imagemtecnologia',
                'url' => 'https://carreira.inhire.com.br/carreiras/imagemtecnologia/',
            ],
            'mazzatech' => [
                'name' => 'Mazzatech',
                'tenant' => 'mazzatech',
                'url' => 'https://carreira.inhire.com.br/carreiras-mazzatech/',
            ],
            'atlantico' => [
                'name' => 'Instituto Atlântico',
                'tenant' => 'atlantico',
                'url' => 'https://carreira.inhire.com.br/carreiras/atlantico/',
            ],
            'dotgroup' => [
                'name' => 'DOT Group',
                'tenant' => 'dotgroup',
                'url' => 'https://dotgroup.inhire.app/vagas',
            ],
            // Portal oficial de carreiras da Venturus na InHire.
            'venturus' => [
                'name' => 'Venturus',
                'tenant' => 'venturus',
                'url' => 'https://carreira.inhire.com.br/carreira-venturus/',
            ],
            // Portal oficial de carreiras da CCM Tecnologia na InHire.
            'ccmtecnologia' => [
                'name' => 'CCM Tecnologia',
                'tenant' => 'ccmtecnologia',
                'url' => 'https://carreira.inhire.com.br/carreiras/ccmtecnologia/',
            ],
            // Portal oficial de carreiras da [N]umbers na InHire.
            'numbers' => [
                'name' => '[N]umbers',
                'tenant' => 'numbers',
                'url' => 'https://carreira.inhire.com.br/carreiras/carreiras-numbers/',
            ],
            // Portal oficial de carreiras da LWSA na InHire.
            'lwsa' => [
                'name' => 'LWSA',
                'tenant' => 'lwsa',
                'url' => 'https://carreira.inhire.com.br/carreiras/lwsa/',
            ],
            // Portal oficial de carreiras da Lighthouse IT na InHire.
            // Portal oficial de carreiras da Qive na InHire.
            'qive' => [
                'name' => 'Qive',
                'tenant' => 'qive',
                'url' => 'https://qive.inhire.app',
            ],
            // Portais oficiais de carreiras confirmados na InHire.
            'klavi' => [
                'name' => 'Klavi',
                'tenant' => 'klavi',
                'url' => 'https://carreira.inhire.com.br/carreiras-klavi/',
            ],
            'digix' => [
                'name' => 'Digix',
                'tenant' => 'digix',
                'url' => 'https://digix.inhire.app/vagas',
            ],
            'openlabs' => [
                'name' => 'Open Labs',
                'tenant' => 'openlabs',
                'url' => 'https://carreira.inhire.com.br/carreiras/openlabs/',
            ],
            'lighthouseit' => [
                'name' => 'Lighthouse IT',
                'tenant' => 'lighthouseit',
                'url' => 'https://carreira.inhire.com.br/carreiras-lighthouseit/',
            ],
            // Portal oficial de carreiras da byx na InHire.
            'byx' => [
                'name' => 'byx',
                'tenant' => 'byx',
                'url' => 'https://byx.inhire.app',
            ],
            // Portal oficial de carreiras da Nomad na InHire.
            'nomad' => [
                'name' => 'Nomad',
                'tenant' => 'nomad',
                'url' => 'https://carreira.inhire.com.br/carreiras/nomad/',
            ],
            // Portal oficial de carreiras da SOW IT Talent na InHire.
            'sowittalent' => [
                'name' => 'SOW IT Talent',
                'tenant' => 'sowittalent',
                'url' => 'https://carreira.inhire.com.br/carreiras/sowittalent/',
            ],
            // Portal oficial de carreiras da PX.Center na InHire.
            'pxcenter' => [
                'name' => 'PX.Center',
                'tenant' => 'pxcenter',
                'url' => 'https://carreira.inhire.com.br/carreiras/pxcenter/',
            ],
            // Portal oficial de carreiras da Cobli na InHire.
            'cobli' => [
                'name' => 'Cobli',
                'tenant' => 'cobli',
                'url' => 'https://cobli.inhire.app/vagas',
            ],
            // Portais oficiais de carreiras da Involves e do Mercado Bitcoin na InHire.
            'involves' => [
                'name' => 'Involves',
                'tenant' => 'involves',
                'url' => 'https://carreira.inhire.com.br/carreiras/involves/',
            ],
            'mb' => [
                'name' => 'Mercado Bitcoin',
                'tenant' => 'mb',
                'url' => 'https://carreira.inhire.com.br/carreiras/mercado-bitcoin/',
            ],
            // Portais oficiais de carreiras da 2Future, Aiko, Alloyal e Appmax na InHire.
            '2future' => [
                'name' => '2Future',
                'tenant' => '2future',
                'url' => 'https://2future.inhire.app/vagas',
            ],
            'aiko' => [
                'name' => 'Aiko',
                'tenant' => 'aiko',
                'url' => 'https://aiko.inhire.app/vagas',
            ],
            'alloyal' => [
                'name' => 'Alloyal',
                'tenant' => 'alloyal',
                'url' => 'https://alloyal.inhire.app/vagas',
            ],
            'appmax' => [
                'name' => 'Appmax',
                'tenant' => 'appmax',
                'url' => 'https://appmax.inhire.app/vagas',
            ],
            // Portal oficial de carreiras da Autopass na InHire.
            'autopass' => [
                'name' => 'Autopass',
                'tenant' => 'autopass',
                'url' => 'https://carreira.inhire.com.br/carreiras/autopass/',
            ],
            // Portal oficial de carreiras da Auvo Tecnologia na InHire.
            'auvo-tecnologia' => [
                'name' => 'Auvo Tecnologia',
                'tenant' => 'auvo-tecnologia',
                'url' => 'https://carreira.inhire.com.br/carreiras-auvo-tecnologia/',
            ],
            // Portal oficial de carreiras da Bankme na InHire.
            'bankme' => [
                'name' => 'Bankme',
                'tenant' => 'bankme',
                'url' => 'https://bankme.inhire.app/vagas/',
            ],
            // Portais oficiais confirmados da Carbigdata, Cielo, Cinga Tech e Cactus Gaming.
            'carbigdata' => [
                'name' => 'Carbigdata',
                'tenant' => 'carbigdata',
                'url' => 'https://carbigdata.inhire.app/vagas',
            ],
            'cielo' => [
                'name' => 'Cielo',
                'tenant' => 'cielo',
                'url' => 'https://cielo.inhire.app/vagas',
            ],
            'cinga' => [
                'name' => 'Cinga Tech',
                'tenant' => 'cinga',
                'url' => 'https://cinga.inhire.app/vagas',
            ],
            'cactus' => [
                'name' => 'Cactus Gaming',
                'tenant' => 'cactus',
                'url' => 'https://cactus.inhire.app/vagas',
            ],
            // Portais oficiais de carreiras da e-Core, Eclipseworks, EVEO e Exati na InHire.
            'ecore' => [
                'name' => 'e-Core',
                'tenant' => 'ecore',
                'url' => 'https://ecore.inhire.app/vagas',
            ],
            'eclipseworks' => [
                'name' => 'Eclipseworks',
                'tenant' => 'eclipseworks',
                'url' => 'https://eclipseworks.inhire.app/vagas',
            ],
            'eveo' => [
                'name' => 'EVEO',
                'tenant' => 'eveo',
                'url' => 'https://eveo.inhire.app/vagas',
            ],
            'exati' => [
                'name' => 'Exati',
                'tenant' => 'exati',
                'url' => 'https://exati.inhire.app/vagas',
            ],
            // Portal oficial de carreiras da Skyone na InHire.
            'skyone' => [
                'name' => 'Skyone',
                'tenant' => 'skyone',
                'url' => 'https://skyone.inhire.app/vagas',
            ],
            // Portal oficial de carreiras da KPMG na InHire.
            'kpmg' => [
                'name' => 'KPMG',
                'tenant' => 'kpmg',
                'url' => 'https://carreira.inhire.com.br/carreiras/kpmg/',
            ],
            // Portais oficiais de carreiras da FacilitaPay, Farmtech, Fintalk, Foxbit e Genyo na InHire.
            'facilitapay' => [
                'name' => 'FacilitaPay',
                'tenant' => 'facilitapay',
                'url' => 'https://facilitapay.inhire.app/vagas',
            ],
            'farmtech' => [
                'name' => 'Farmtech',
                'tenant' => 'farmtech',
                'url' => 'https://farmtech.inhire.app/vagas',
            ],
            'fintalk' => [
                'name' => 'Fintalk',
                'tenant' => 'fintalk',
                'url' => 'https://fintalk.inhire.app/vagas',
            ],
            'foxbit' => [
                'name' => 'Foxbit',
                'tenant' => 'foxbit',
                'url' => 'https://foxbit.inhire.app/vagas',
            ],
            'genyo' => [
                'name' => 'Genyo',
                'tenant' => 'genyo',
                'url' => 'https://genyo.inhire.app/vagas',
            ],
            // Portais oficiais de carreiras da ICON Solutions, IPNET by Vivo, iSystems e IVENTIS.
            'icon-solutions' => [
                'name' => 'ICON Solutions',
                'tenant' => 'iconit',
                'url' => 'https://carreira.inhire.com.br/carreiras-iconsolutions/',
            ],
            'ipnet' => [
                'name' => 'IPNET by Vivo',
                'tenant' => 'ipnet',
                'url' => 'https://carreira.inhire.com.br/carreiras-ipnet/',
            ],
            'isystems' => [
                'name' => 'iSystems',
                'tenant' => 'isystems',
                'url' => 'https://isystems.inhire.app/vagas',
            ],
            'iventis' => [
                'name' => 'IVENTIS',
                'tenant' => 'iventis',
                'url' => 'https://iventis.inhire.app/vagas',
            ],
            // Portais oficiais de carreiras de Jeitto, Kamino, Kanastra, Kiwify e Kstack na InHire.
            'jeitto' => [
                'name' => 'Jeitto',
                'tenant' => 'jeitto',
                'url' => 'https://jeitto.inhire.app/vagas',
            ],
            'kamino' => [
                'name' => 'Kamino',
                'tenant' => 'kamino',
                'url' => 'https://kamino.inhire.app/vagas',
            ],
            'kanastra' => [
                'name' => 'Kanastra',
                'tenant' => 'kanastra',
                'url' => 'https://kanastra.inhire.app/vagas',
            ],
            'kiwify' => [
                'name' => 'Kiwify',
                'tenant' => 'kiwify',
                'url' => 'https://kiwify.inhire.app/vagas',
            ],
            'kstack' => [
                'name' => 'Kstack',
                'tenant' => 'kstack',
                'url' => 'https://kstack.inhire.app/vagas',
            ],
            'labware' => [
                'name' => 'LabWare',
                'tenant' => 'labware',
                'url' => 'https://carreira.inhire.com.br/carreiras/labware/',
            ],
            'lastlink' => [
                'name' => 'Lastlink',
                'tenant' => 'lastlink',
                'url' => 'https://carreira.inhire.com.br/carreiras/lastlink/',
            ],
            'lemon-energia' => [
                'name' => 'Lemon Energia',
                'tenant' => 'lemon',
                'url' => 'https://carreira.inhire.com.br/carreiras-lemon/',
            ],
            'magazord' => [
                'name' => 'Magazord',
                'tenant' => 'magazord',
                'url' => 'https://carreira.inhire.com.br/carreiras-magazord/',
            ],
            'medway' => [
                'name' => 'Medway',
                'tenant' => 'medway',
                'url' => 'https://carreira.inhire.com.br/carreiras/medway/',
            ],
            'mksolutions' => [
                'name' => 'MK Solutions',
                'tenant' => 'mksolutions',
                'url' => 'https://mksolutions.inhire.app/vagas',
            ],
            'nuvemshop' => [
                'name' => 'Nuvemshop',
                'tenant' => 'nuvemshop-tiendanube',
                'url' => 'https://nuvemshop-tiendanube.inhire.app/vagas',
            ],

            // Portal oficial de carreiras do Reclame AQUI na InHire.
            'reclameaqui' => [
                'name' => 'Reclame AQUI',
                'tenant' => 'reclameaqui',
                'url' => 'https://carreira.inhire.com.br/carreiras/reclameaqui/',
            ],

            // Portais oficiais adicionais confirmados na InHire.
            'alelo' => [
                'name' => 'Alelo',
                'tenant' => 'alelo',
                'url' => 'https://alelo.inhire.app/vagas',
            ],
            'olist' => [
                'name' => 'Olist',
                'tenant' => 'olist',
                'url' => 'https://carreira.inhire.com.br/carreiras-olist/',
            ],
            'matera' => [
                'name' => 'Matera',
                'tenant' => 'matera',
                'url' => 'https://carreira.inhire.com.br/carreiras/matera/',
            ],
            'alice' => [
                'name' => 'Alice',
                'tenant' => 'alice',
                'url' => 'https://carreira.inhire.com.br/alice/',
            ],
            'livelo' => [
                'name' => 'Livelo',
                'tenant' => 'sejalivelo',
                'url' => 'https://carreira.inhire.com.br/carreiras/sejalivelo/',
            ],
            'avenue' => [
                'name' => 'Avenue',
                'tenant' => 'avenue',
                'url' => 'https://carreira.inhire.com.br/carreiras/avenue/',
            ],
            'zig' => [
                'name' => 'Zig',
                'tenant' => 'zig',
                'url' => 'https://carreira.inhire.com.br/carreiras-zig/',
            ],
            'pravaler' => [
                'name' => 'Pravaler',
                'tenant' => 'pravaler',
                'url' => 'https://carreira.inhire.com.br/carreiras/pravaler/',
            ],
            'v4-company' => [
                'name' => 'V4 Company',
                'tenant' => 'v4-company',
                'url' => 'https://carreira.inhire.com.br/carreiras-v4-company/',
            ],
            'global-system' => [
                'name' => 'Global System',
                'tenant' => 'global-system',
                'url' => 'https://carreira.inhire.com.br/carreiras-global-system/',
            ],
            'banni' => [
                'name' => 'Banni',
                'tenant' => 'banni',
                'url' => 'https://carreira.inhire.com.br/carreiras/banni/',
            ],
            'vitru' => [
                'name' => 'Vitru Educação',
                'tenant' => 'vitru',
                'url' => 'https://carreira.inhire.com.br/carreiras/vitru/',
            ],

        ],
    ],

    'mindsight' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'guidance' => [
                'name' => 'Guidance',
                'url' => 'https://oportunidades.mindsight.com.br/guidance',
            ],

            'sankhya' => [
                'name' => 'Sankhya',
                'url' => 'https://oportunidades.mindsight.com.br/sankhya',
            ],
        ],
    ],

    'gupy' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            // Portal oficial da VLI Logística na Gupy.
            'vli-vagas-externas' => [
                'name' => 'VLI Logística',
                'url' => 'https://vli-vagas-externas.gupy.io/',
                'technology_only' => true,
            ],

            // Portal oficial da ISA ENERGIA BRASIL na Gupy.
            'isaenergiabrasil' => [
                'name' => 'ISA ENERGIA BRASIL',
                'url' => 'https://isaenergiabrasil.gupy.io/',
                'technology_only' => true,
            ],

            'venhasersafra' => [
                'name' => 'Banco Safra',
                'url' => 'https://venhasersafra.gupy.io/',
                'technology_only' => true,
            ],
            'targetsistemas' => [
                'name' => 'Target Sistemas',
                'url' => 'https://targetsistemas.gupy.io/',
                'technology_only' => true,
            ],
            'tecban' => [
                'name' => 'Tecban',
                'url' => 'https://tecban.gupy.io/',
                'technology_only' => true,
            ],
            'telemont' => [
                'name' => 'Telemont',
                'url' => 'https://telemont.gupy.io/',
                'technology_only' => true,
            ],
            'truckpad' => [
                'name' => 'TruckPad',
                'url' => 'https://truckpad.gupy.io/',
                'technology_only' => true,
            ],
            'webjump' => [
                'name' => 'Webjump',
                'url' => 'https://webjump.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial da Crown Brasil (Crown Lift Trucks) na Gupy.
            // DUPLICADA (comentada, não excluída): 'crownbrasil' continua ativa em [gupy > targeted_companies].
            // 'crownbrasil' => [
                // 'name' => 'Crown Brasil',
                // 'url' => 'https://crownbrasil.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'mtpbrasil' continua ativa em [gupy > targeted_companies].
            // 'mtpbrasil' => [
                // 'name' => 'MTP Métodos e Tecnologia',
                // 'url' => 'https://mtpbrasil.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'aliare' continua ativa em [gupy > targeted_companies].
            // 'aliare' => [
                // 'name' => 'Aliare',
                // 'url' => 'https://aliare.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'agriness' continua ativa em [gupy > targeted_companies].
            // 'agriness' => [
                // 'name' => 'Agriness',
                // 'url' => 'https://agriness.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'fadami' continua ativa em [gupy > targeted_companies].
            // 'fadami' => [
                // 'name' => 'Fadami',
                // 'url' => 'https://fadami.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'sidi' continua ativa em [gupy > targeted_companies].
            // 'sidi' => [
                // 'name' => 'SiDi',
                // 'url' => 'https://sidi.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'fueltech' continua ativa em [gupy > targeted_companies].
            // 'fueltech' => [
                // 'name' => 'FuelTech',
                // 'url' => 'https://fueltech.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'ambevtech' continua ativa em [gupy > targeted_companies].
            // 'ambevtech' => [
                // 'name' => 'Ambev Tech',
                // 'url' => 'https://ambevtech.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'claranet' continua ativa em [gupy > targeted_companies].
            // 'claranet' => [
                // 'name' => 'Claranet',
                // 'url' => 'https://claranet.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'software' continua ativa em [gupy > targeted_companies].
            // 'software' => [
                // 'name' => 'Software.com.br',
                // 'url' => 'https://software.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'gertec' continua ativa em [gupy > targeted_companies].
            // 'gertec' => [
                // 'name' => 'Gertec Brasil',
                // 'url' => 'https://gertec.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'gaudium' continua ativa em [gupy > targeted_companies].
            // 'gaudium' => [
                // 'name' => 'Gaudium',
                // 'url' => 'https://gaudium.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'vtal' continua ativa em [gupy > targeted_companies].
            // 'vtal' => [
                // 'name' => 'V.tal',
                // 'url' => 'https://vtal.gupy.io/',
                // 'technology_only' => true,
            // ],

            // DUPLICADA (comentada, não excluída): 'aurum' continua ativa em [gupy > targeted_companies].
            // 'aurum' => [
                // 'name' => 'Aurum Software',
                // 'url' => 'https://aurum.gupy.io/',
                // 'career_page_url' => 'https://www.aurum.com.br/trabalhe-conosco/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'capemisa' continua ativa em [gupy > targeted_companies].
            // 'capemisa' => [
                // 'name' => 'CAPEMISA',
                // 'url' => 'https://capemisa.gupy.io/',
                // 'technology_only' => true,
            // ],
            'agrotis' => [
                'name' => 'AGROTIS',
                'url' => 'https://agrotis.gupy.io/',
                'technology_only' => true,
            ],

            'brasilprev' => [
                'name' => 'Brasilprev',
                'url' => 'https://brasilprev.gupy.io/',
                'technology_only' => true,
            ],

            'ciee' => [
                'name' => 'CIEE',
                'url' => 'https://ciee.gupy.io/',
            ],

            'solarcocacola' => [
                'name' => 'Solar Coca-Cola',
                'url' => 'https://solarcocacola.gupy.io/',
            ],

            'semparar' => [
                'name' => 'Sem Parar Corpay',
                'url' => 'https://semparar.gupy.io/',
            ],

            'globalweb' => [
                'name' => 'Globalweb',
                'url' => 'https://sejaglobalweb.gupy.io/',
                'technology_only' => true,
            ],

            'ztech' => [
                'name' => 'Z-Tech',
                'url' => 'https://ztech.gupy.io/',
                'technology_only' => true,
            ],

            'talentoslight' => [
                'name' => 'Light',
                'url' => 'https://talentoslight.gupy.io/',
                'technology_only' => true,
            ],

            'vemprabip' => [
                'name' => 'BIP Brasil',
                'url' => 'https://vemprabip.gupy.io/',
                'technology_only' => true,
            ],

            'riachuelo' => [
                'name' => 'Riachuelo',
                'url' => 'https://riachuelo.gupy.io/',
                'technology_only' => true,
            ],

            'dasa-tech' => [
                'name' => 'Dasa Tech',
                'url' => 'https://dasatecnologia.gupy.io/',
                'technology_only' => true,
            ],

            'ciahering' => [
                'name' => 'Cia. Hering',
                'url' => 'https://ciahering.gupy.io/',
                'technology_only' => true,
            ],

            'rdsaude-corporativo' => [
                'name' => 'RD Saúde',
                'url' => 'https://rdsaude-corporativo.gupy.io/',
                'technology_only' => true,
            ],

            'neogridcarreiras' => [
                'name' => 'Neogrid',
                'url' => 'https://neogridcarreiras.gupy.io/',
                'technology_only' => true,
            ],

            'samsungsds' => [
                'name' => 'Samsung SDS Latin America',
                'url' => 'https://samsungsds.gupy.io/',
                'technology_only' => true,
            ],

            'lopes-gupy' => [
                'name' => 'Lopes Consultoria',
                'url' => 'https://vagaslopes.gupy.io/',
                'technology_only' => true,
            ],


            'claro' => [
                'name' => 'Claro',
                'url' => 'https://vempraclaro.gupy.io/',
            ],

            'globalhitss' => [
                'name' => 'Global Hitss',
                'url' => 'https://globalhitss.gupy.io/',
            ],

            'embarquejca' => [
                'name' => 'Grupo JCA',
                'url' => 'https://embarquejca.gupy.io/',
            ],

            'brasilcenter' => [
                'name' => 'Brasil Center (BCC)',
                'url' => 'https://vemprabcc.gupy.io/',
            ],

            'azzas' => [
                'name' => 'AZZAS 2154',
                'url' => 'https://azzasfashion.gupy.io/',
            ],

            'cepel' => [
                'name' => 'CEPEL',
                'url' => 'https://cepel.gupy.io/',
            ],

            'e-deploy' => [
                'name' => 'E-Deploy / 3S Checkout',
                'url' => 'https://e-deploy.gupy.io/',
            ],

            'smartnx' => [
                'name' => 'Smart NX',
                'url' => 'https://smartnx.gupy.io/',
            ],

            'cea' => [
                'name' => 'C&A',
                'url' => 'https://cea.gupy.io/',
                'technology_only' => true,
            ],

            'viceri-vagas' => [
                'name' => 'Viceri',
                'url' => 'https://viceri-vagas.gupy.io/',
            ],

            'daniel-ip' => [
                'name' => 'DANIEL / Daniel Advogados',
                'url' => 'https://daniel-ip.gupy.io/',
                'technology_only' => true,
            ],

            'alpargatas' => [
                'name' => 'Alpargatas',
                'url' => 'https://alpargatas.gupy.io/',
                'technology_only' => true,
            ],

            'oceanica' => [
                'name' => 'Oceânica Engenharia e Consultoria S.A.',
                'url' => 'https://sejaoceanica.gupy.io/',
                'technology_only' => true,
            ],

            'axiaenergia' => [
                'name' => 'AXIA Energia',
                'url' => 'https://axiaenergia.gupy.io/',
                'technology_only' => true,
            ],

            'netsecurity' => [
                'name' => 'NetSecurity',
                'url' => 'https://netsecurity.gupy.io/',
                'technology_only' => true,
            ],

            'caju' => [
                'name' => 'Caju',
                'url' => 'https://caju.gupy.io/',
                'technology_only' => true,
            ],

            'globo' => [
                'name' => 'Globo',
                'url' => 'https://globo.gupy.io/',
                'technology_only' => true,
            ],

            'drogaria-globo' => [
                'name' => 'Drogaria Globo',
                'url' => 'https://drogariaglobo.gupy.io/',
                'technology_only' => true,
            ],

            'supergasbras' => [
                'name' => 'Supergasbras',
                'url' => 'https://supergasbras.gupy.io/',
            ],

            'skill-consultoria' => [
                'name' => 'Skill Consultoria',
                'url' => 'https://skillconsultoria.gupy.io/',
            ],

            'unidas' => [
                'name' => 'Unidas',
                'url' => 'https://unidas.gupy.io/',
                'technology_only' => true,
            ],

            'assai' => [
                'name' => 'Assaí Atacadista',
                'url' => 'https://assai.gupy.io/',
                'technology_only' => true,
            ],

            'stefanini' => [
                'name' => 'Stefanini Group',
                'url' => 'https://stefanini.gupy.io/',
                'technology_only' => true,
            ],

            'vivodigital' => [
                'name' => 'Vivo — Tech e Digital',
                'url' => 'https://vivodigital.gupy.io/',
                'technology_only' => true,
            ],

            'areastecnicasvivo' => [
                'name' => 'Áreas Técnicas Vivo',
                'url' => 'https://areastecnicasvivo.gupy.io/',
                'technology_only' => true,
            ],

            'novaescola' => [
                'name' => 'Nova Escola',
                'url' => 'https://novaescola.gupy.io/',
                'technology_only' => true,
            ],

            'ativa' => [
                'name' => 'Ativa',
                'url' => 'https://ativa.gupy.io/',
                'technology_only' => true,
            ],

            'vemproitau' => [
                'name' => 'Itaú',
                'url' => 'https://vemproitau.gupy.io/',
                'career_page_url' => 'https://carreiras.itau.com.br/',
                'technology_only' => true,
            ],

            'grupoboticario' => [
                'name' => 'Grupo Boticário',
                'url' => 'https://grupoboticario.gupy.io/',
                'technology_only' => true,
            ],

            'cogna' => [
                'name' => 'Cogna (Kroton)',
                'url' => 'https://cogna.gupy.io/',
                'technology_only' => true,
            ],

            'ambev' => [
                'name' => 'Ambev (Anheuser-Busch InBev)',
                'url' => 'https://ambev.gupy.io/',
                'technology_only' => true,
            ],

            'vemprarede' => [
                'name' => 'Rede',
                'url' => 'https://vemprarede.gupy.io/',
                'technology_only' => true,
            ],

            'yduqs-tech' => [
                'name' => 'YDUQS - Vagas Tech',
                'url' => 'https://yduqstech.gupy.io/',
                'technology_only' => true,
            ],

            'uol' => [
                'name' => 'UOL',
                'url' => 'https://uol.gupy.io/',
                'technology_only' => true,
            ],

            'pagseguro' => [
                'name' => 'PagBank (PagSeguro)',
                'url' => 'https://pagseguro.gupy.io/',
                'technology_only' => true,
            ],

            'compass' => [
                'name' => 'Compass UOL',
                'url' => 'https://compass.gupy.io/',
                'technology_only' => true,
            ],

            'uoledtech' => [
                'name' => 'UOL EdTech',
                'url' => 'https://uoledtech.gupy.io/',
                'technology_only' => true,
            ],

            'edgeuol' => [
                'name' => 'Edge.UOL',
                'url' => 'https://edgeuol.gupy.io/',
                'technology_only' => true,
            ],

            'vagas-youse' => [
                'name' => 'Youse Seguros',
                'url' => 'https://vagas-youse.gupy.io/',
                'technology_only' => true,
            ],

            'cvccorp' => [
                'name' => 'CVC Corp',
                'url' => 'https://cvccorp.gupy.io/',
                'technology_only' => true,
            ],

            'hurb' => [
                'name' => 'Hurb',
                'url' => 'https://hurb.gupy.io/',
                'technology_only' => true,
            ],

            'intelipost' => [
                'name' => 'Intelipost',
                'url' => 'https://intelipost.gupy.io/',
                'technology_only' => true,
            ],

            'porto' => [
                'name' => 'Porto (Porto Seguro)',
                'url' => 'https://porto.gupy.io/',
                'technology_only' => true,
            ],

            'vivo' => [
                'name' => 'Vivo — Telefônica Brasil',
                'url' => 'https://vivo.gupy.io/',
                'technology_only' => true,
            ],

            'afya' => [
                'name' => 'Afya Educacional',
                'url' => 'https://afya.gupy.io/',
            ],

            'localiza' => [
                'name' => 'Localiza&Co',
                'url' => 'https://localiza.gupy.io/',
                'technology_only' => true,
            ],

            // DUPLICADA (comentada, não excluída): 'qualitydigital' continua ativa em [gupy > targeted_companies].
            // 'qualitydigital' => [
                // 'name' => 'Quality Digital',
                // 'url' => 'https://qualitydigital.gupy.io/',
            // ],
            'evoluservices' => [
                'name' => 'Evoluservices',
                'url' => 'https://evoluservices.gupy.io/',
                'technology_only' => true,
            ],

            'eletromidia' => [
                'name' => 'Eletromidia',
                'url' => 'https://eletromidia.gupy.io/',
            ],

            'tecnologiarededor' => [
                'name' => "Rede D'Or | Tecnologia",
                'url' => 'https://tecnologiarededor.gupy.io/',
            ],

            'darede' => [
                'name' => 'Darede',
                'url' => 'https://darede.gupy.io/',
            ],

            'vempranexdom' => [
                'name' => 'NEXDOM Healthtech',
                'url' => 'https://vempranexdom.gupy.io/',
            ],
            'anbima' => [
                'name' => 'ANBIMA',
                'url' => 'https://anbima.gupy.io/',
            ],

            'golcarreiras' => [
                'name' => 'GOL Linhas Aéreas',
                'url' => 'https://golcarreiras.gupy.io/',
            ],

            'voeazul' => [
                'name' => 'Azul Linhas Aéreas',
                'url' => 'https://voeazul.gupy.io/',
            ],

            'asaas' => [
                'name' => 'Asaas',
                'url' => 'https://asaas.gupy.io/',
                'technology_only' => true,
            ],

            'clicksign' => [
                'name' => 'Clicksign',
                'url' => 'https://clicksign.gupy.io/',
                'technology_only' => true,
            ],

            'gruposysmap' => [
                'name' => 'Grupo SysMap',
                'url' => 'https://gruposysmap.gupy.io/',
                'technology_only' => true,
            ],

            'alterdata' => [
                'name' => 'Alterdata Software',
                'url' => 'https://alterdata.gupy.io/',
                'technology_only' => true,
            ],

            'ipiranga' => [
                'name' => 'Ipiranga',
                'url' => 'https://ipiranga.gupy.io/',
                'technology_only' => true,
            ],

            'atento-ti' => [
                'name' => 'Atento TI',
                'url' => 'https://atentoti.gupy.io/',
                'technology_only' => true,
            ],

            'grupotecnospeed' => [
                'name' => 'Grupo TecnoSpeed',
                'url' => 'https://grupotecnospeed.gupy.io/',
                'technology_only' => true,
            ],

            'icarotech' => [
                'name' => 'Ícaro Tech',
                'url' => 'https://icarotech.gupy.io/',
                'technology_only' => true,
            ],

            'raizen' => [
                'name' => 'Raízen',
                'url' => 'https://genteraizen.gupy.io/',
                'technology_only' => true,
            ],

            'bancosofisa' => [
                'name' => 'Banco Sofisa',
                'url' => 'https://bancosofisa.gupy.io/',
            ],

            'inmetrics' => [
                'name' => 'Inmetrics',
                'url' => 'https://inmetrics.gupy.io/',
                'technology_only' => true,
            ],

            'mrvco' => [
                'name' => 'MRV&CO',
                'url' => 'https://vagas-mrveco.gupy.io/',
                'technology_only' => true,
            ],

            'keeggotech' => [
                'name' => 'Keeggo Tech',
                'url' => 'https://keeggotech.gupy.io/',
                'technology_only' => true,
            ],

            // DUPLICADA (comentada, não excluída): 'senaicetiqt' continua ativa em [gupy > targeted_companies].
            // 'senaicetiqt' => [
                // 'name' => 'SENAI CETIQT',
                // 'url' => 'https://senaicetiqt.gupy.io/',
            // ],
            // DUPLICADA (comentada, não excluída): 'tim-brasil' continua ativa em [gupy > targeted_companies].
            // 'tim-brasil' => [
                // 'name' => 'TIM Brasil',
                // 'url' => 'https://vemprotime.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'saipos' continua ativa em [gupy > targeted_companies].
            // 'saipos' => [
                // 'name' => 'Saipos',
                // 'url' => 'https://saipos.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'sbt' continua ativa em [gupy > targeted_companies].
            // 'sbt' => [
                // 'name' => 'SBT',
                // 'url' => 'https://sejasbt.gupy.io/',
                // 'technology_only' => true,
            // ],

            // DUPLICADA (comentada, não excluída): 'melhorenvio' continua ativa em [gupy > targeted_companies].
            // 'melhorenvio' => [
                // 'name' => 'Melhor Envio',
                // 'url' => 'https://melhorenvio.gupy.io/',
                // 'technology_only' => true,
            // ],



            // DUPLICADA (comentada, não excluída): 'gran' continua ativa em [gupy > targeted_companies].
            // 'gran' => [
                // 'name' => 'GRAN',
                // 'url' => 'https://vemsergran.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'recordtv' continua ativa em [gupy > targeted_companies].
            // 'recordtv' => [
                // 'name' => 'Record TV (Grupo Record)',
                // 'url' => 'https://recordtv.gupy.io/',
                // 'technology_only' => true,
            // ],

            // Portal oficial da Invent Software na Gupy; monitoramento restrito a vagas de tecnologia.
            // DUPLICADA (comentada, não excluída): 'inventsoftware' continua ativa em [gupy > targeted_companies].
            // 'inventsoftware' => [
                // 'name' => 'Invent Software',
                // 'url' => 'https://inventsoftware.gupy.io/',
                // 'technology_only' => true,
            // ],
          
            // DUPLICADA (comentada, não excluída): 'softdesign' continua ativa em [gupy > targeted_companies].
            // 'softdesign' => [
                // 'name' => 'SoftDesign',
                // 'url' => 'https://softdesign.gupy.io/',
                // 'technology_only' => true,
            // ],  

            // Portal oficial do Instituto de Pesquisas ELDORADO na Gupy.
            // DUPLICADA (comentada, não excluída): 'instituto-eldorado' continua ativa em [gupy > targeted_companies].
            // 'instituto-eldorado' => [
                // 'name' => 'Instituto de Pesquisas ELDORADO',
                // 'url' => 'https://institutoeldorado.gupy.io/',
                // 'technology_only' => true,
            // ],

            // Portal oficial da Spread Tecnologia na Gupy.
            // DUPLICADA (comentada, não excluída): 'spread' continua ativa em [gupy > targeted_companies].
            // 'spread' => [
                // 'name' => 'Spread Tecnologia',
                // 'url' => 'https://spread.gupy.io/',
                // 'technology_only' => true,
            // ],
            // Portal oficial da Digibee na Gupy; monitoramento restrito a vagas de tecnologia.
            // DUPLICADA (comentada, não excluída): 'digibee' continua ativa em [gupy > targeted_companies].
            // 'digibee' => [
                // 'name' => 'Digibee',
                // 'url' => 'https://digibee.gupy.io/',
                // 'technology_only' => true,
            // ],
            // Portal oficial de carreiras da Mercos na Gupy.
            // DUPLICADA (comentada, não excluída): 'mercos' continua ativa em [gupy > targeted_companies].
            // 'mercos' => [
                // 'name' => 'Mercos',
                // 'url' => 'https://mercos.gupy.io/',
                // 'technology_only' => true,
            // ],

            // Portais oficiais adicionados para monitoramento direcionado na Gupy.
            // DUPLICADA (comentada, não excluída): 'bib' continua ativa em [gupy > targeted_companies].
            // 'bib' => [
                // 'name' => 'Banco Industrial do Brasil (BIB)',
                // 'url' => 'https://bib.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'ncs' continua ativa em [gupy > targeted_companies].
            // 'ncs' => [
                // 'name' => 'Grupo ITG',
                // 'url' => 'https://ncs.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'pessemdor' continua ativa em [gupy > targeted_companies].
            // 'pessemdor' => [
                // 'name' => 'Pés Sem Dor',
                // 'url' => 'https://pessemdor.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'agendaassessoria' continua ativa em [gupy > targeted_companies].
            // 'agendaassessoria' => [
                // 'name' => 'Agenda Assessoria',
                // 'url' => 'https://agendaassessoria.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'cloudplusplus' continua ativa em [gupy > targeted_companies].
            // 'cloudplusplus' => [
                // 'name' => 'CPP Digital',
                // 'url' => 'https://cloudplusplus.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'arteristecnologia' continua ativa em [gupy > targeted_companies].
            // 'arteristecnologia' => [
                // 'name' => 'Arteris Tecnologia e Inovação',
                // 'url' => 'https://arteristecnologia.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'prophixlatam' continua ativa em [gupy > targeted_companies].
            // 'prophixlatam' => [
                // 'name' => 'Prophix Latam',
                // 'url' => 'https://prophixlatam.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'technomar' continua ativa em [gupy > targeted_companies].
            // 'technomar' => [
                // 'name' => 'Technomar Engenharia',
                // 'url' => 'https://technomar.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'gntech' continua ativa em [gupy > targeted_companies].
            // 'gntech' => [
                // 'name' => 'GnTech Exames',
                // 'url' => 'https://gntech.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'justsolutions' continua ativa em [gupy > targeted_companies].
            // 'justsolutions' => [
                // 'name' => 'Just Solutions',
                // 'url' => 'https://justsolutions.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'b4a' continua ativa em [gupy > targeted_companies].
            // 'b4a' => [
                // 'name' => 'B4A',
                // 'url' => 'https://b4a.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'iplace' continua ativa em [gupy > targeted_companies].
            // 'iplace' => [
                // 'name' => 'iPlace',
                // 'url' => 'https://iplace.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'vemprasofist' continua ativa em [gupy > targeted_companies].
            // 'vemprasofist' => [
                // 'name' => 'Sofist',
                // 'url' => 'https://vemprasofist.gupy.io/',
                // 'technology_only' => true,
            // ],

            // Portal oficial da Docket na Gupy.
            // DUPLICADA (comentada, não excluída): 'docket' continua ativa em [gupy > targeted_companies].
            // 'docket' => [
                // 'name' => 'Docket',
                // 'url' => 'https://docket.gupy.io/',
                // 'technology_only' => true,
            // ],

            // Portal oficial da Nelogica na Gupy.
            // DUPLICADA (comentada, não excluída): 'nelogica' continua ativa em [gupy > targeted_companies].
            // 'nelogica' => [
                // 'name' => 'Nelogica',
                // 'url' => 'https://nelogica.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'akross' continua ativa em [gupy > targeted_companies].
            // 'akross' => [
                // 'name' => 'Akross',
                // 'url' => 'https://akross.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'algar' continua ativa em [gupy > targeted_companies].
            // 'algar' => [
                // 'name' => 'Algar Tech',
                // 'url' => 'https://algar.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'bemobi' continua ativa em [gupy > targeted_companies].
            // 'bemobi' => [
                // 'name' => 'Bemobi',
                // 'url' => 'https://bemobi.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'boavista' continua ativa em [gupy > targeted_companies].
            // 'boavista' => [
                // 'name' => 'Boa Vista Tecnologia',
                // 'url' => 'https://boavista.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'cadastra' continua ativa em [gupy > targeted_companies].
            // 'cadastra' => [
                // 'name' => 'Cadastra',
                // 'url' => 'https://cadastra.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'cesar' continua ativa em [gupy > targeted_companies].
            // 'cesar' => [
                // 'name' => 'CESAR',
                // 'url' => 'https://cesar.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'clearsale' continua ativa em [gupy > targeted_companies].
            // 'clearsale' => [
                // 'name' => 'ClearSale',
                // 'url' => 'https://clearsale.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'clickbus' continua ativa em [gupy > targeted_companies].
            // 'clickbus' => [
                // 'name' => 'ClickBus',
                // 'url' => 'https://clickbus.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'dock' continua ativa em [gupy > targeted_companies].
            // 'dock' => [
                // 'name' => 'Dock',
                // 'url' => 'https://dock.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'confitec' continua ativa em [gupy > targeted_companies].
            // 'confitec' => [
                // 'name' => 'Confitec',
                // 'url' => 'https://confitec.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'convenia' continua ativa em [gupy > targeted_companies].
            // 'convenia' => [
                // 'name' => 'Convenia',
                // 'url' => 'https://convenia.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'corebiz' continua ativa em [gupy > targeted_companies].
            // 'corebiz' => [
                // 'name' => 'Corebiz',
                // 'url' => 'https://corebiz.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'cortex' continua ativa em [gupy > targeted_companies].
            // 'cortex' => [
                // 'name' => 'Cortex',
                // 'url' => 'https://cortex.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'creditas' continua ativa em [gupy > targeted_companies].
            // 'creditas' => [
                // 'name' => 'Creditas',
                // 'url' => 'https://creditas.gupy.io/',
                // 'technology_only' => true,
            // ],
            // Portal dedicado à área de tecnologia do Grupo Autoglass.
            'autoglass-tech' => [
                'name' => 'Grupo Autoglass Tech',
                'url' => 'https://autoglasstech.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial de carreiras do Inatel.
            'inatel' => [
                'name' => 'Instituto Nacional de Telecomunicações - Inatel',
                'url' => 'https://inatel.gupy.io/',
                'technology_only' => true,
            ],
            // Portal corporativo da Americanas na Gupy.
            'americanas' => [
                'name' => 'Americanas',
                'url' => 'https://americanas.gupy.io/',
                'technology_only' => true,
            ],
            // DUPLICADA (comentada, não excluída): 'digio' continua ativa em [gupy > targeted_companies].
            // 'digio' => [
                // 'name' => 'Digio',
                // 'url' => 'https://digio.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'dotz' continua ativa em [gupy > targeted_companies].
            // 'dotz' => [
                // 'name' => 'Dotz',
                // 'url' => 'https://dotz.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'gamersclub' continua ativa em [gupy > targeted_companies].
            // 'gamersclub' => [
                // 'name' => 'Gamers Club',
                // 'url' => 'https://gamersclub.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'genial' continua ativa em [gupy > targeted_companies].
            // 'genial' => [
                // 'name' => 'Genial Investimentos',
                // 'url' => 'https://genial.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'invillia' continua ativa em [gupy > targeted_companies].
            // 'invillia' => [
                // 'name' => 'Invillia',
                // 'url' => 'https://invillia.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'ishtecnologia' continua ativa em [gupy > targeted_companies].
            // 'ishtecnologia' => [
                // 'name' => 'ISH Tecnologia',
                // 'url' => 'https://ishtecnologia.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'leega' continua ativa em [gupy > targeted_companies].
            // 'leega' => [
                // 'name' => 'Leega',
                // 'url' => 'https://leega.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'looqbox' continua ativa em [gupy > targeted_companies].
            // 'looqbox' => [
                // 'name' => 'Looqbox',
                // 'url' => 'https://looqbox.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'm4u' continua ativa em [gupy > targeted_companies].
            // 'm4u' => [
                // 'name' => 'M4U',
                // 'url' => 'https://m4u.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'mandae' continua ativa em [gupy > targeted_companies].
            // 'mandae' => [
                // 'name' => 'Mandaê',
                // 'url' => 'https://mandae.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'mobit' continua ativa em [gupy > targeted_companies].
            // 'mobit' => [
                // 'name' => 'Mobit Tecnologia',
                // 'url' => 'https://mobit.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'movida' continua ativa em [gupy > targeted_companies].
            // 'movida' => [
                // 'name' => 'Movida',
                // 'url' => 'https://movida.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'mundiale' continua ativa em [gupy > targeted_companies].
            // 'mundiale' => [
                // 'name' => 'Mundiale',
                // 'url' => 'https://mundiale.gupy.io/',
                // 'technology_only' => true,
            // ],
                    // DUPLICADA (comentada, não excluída): 'mundipagg' continua ativa em [gupy > targeted_companies].
                    // 'mundipagg' => [
                // 'name' => 'Mundipagg',
                // 'url' => 'https://mundipagg.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'nexxera' continua ativa em [gupy > targeted_companies].
            // 'nexxera' => [
                // 'name' => 'Nexxera',
                // 'url' => 'https://nexxera.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'nodis' continua ativa em [gupy > targeted_companies].
            // 'nodis' => [
                // 'name' => 'Nodis',
                // 'url' => 'https://nodis.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'orizon' continua ativa em [gupy > targeted_companies].
            // 'orizon' => [
                // 'name' => 'Orizon Valorização de Resíduos',
                // 'url' => 'https://orizon.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'padtec' continua ativa em [gupy > targeted_companies].
            // 'padtec' => [
                // 'name' => 'Padtec',
                // 'url' => 'https://padtec.gupy.io/',
                // 'technology_only' => true,
            // ],
            'pagarme' => [
                'name' => 'Pagar.me',
                'url' => 'https://pagarme.gupy.io/',
                'technology_only' => true,
            ],
            'phoebus' => [
                'name' => 'Phoebus',
                'url' => 'https://phoebus.gupy.io/',
                'technology_only' => true,
            ],
            'pitzi' => [
                'name' => 'Pitzi',
                'url' => 'https://pitzi.gupy.io/',
                'technology_only' => true,
            ],
            'positivo' => [
                'name' => 'Positivo',
                'url' => 'https://positivo.gupy.io/',
                'technology_only' => true,
            ],
            'sciensa' => [
                'name' => 'Sciensa',
                'url' => 'https://sciensa.gupy.io/',
                'technology_only' => true,
            ],
            'zenvia' => [
                'name' => 'Zenvia',
                'url' => 'https://zenvia.gupy.io/',
                'technology_only' => true,
            ],
                    'smarthis' => [
                'name' => 'Smarthis',
                'url' => 'https://smarthis.gupy.io/',
                'technology_only' => true,
            ],
            'mignow' => [
                'name' => 'MIGNOW',
                'url' => 'https://mignow.gupy.io/',
                'technology_only' => true,
            ],
            'tradetechnology' => [
                'name' => 'Grupo Trade Technology',
                'url' => 'https://tradetechnology.gupy.io/',
                'technology_only' => true,
            ],
            'wine' => [
                'name' => 'Wine',
                'url' => 'https://wine.gupy.io/',
                'technology_only' => true,
            ],
            'pmweb' => [
                'name' => 'Pmweb',
                'url' => 'https://pmweb.gupy.io/',
                'technology_only' => true,
            ],
            'kenlo' => [
                'name' => 'Kenlo',
                'url' => 'https://kenlo.gupy.io/',
                'technology_only' => true,
            ],
            'vereda' => [
                'name' => 'Vereda Educação',
                'url' => 'https://vereda.gupy.io/',
                'technology_only' => true,
            ],
            'gruponexxees' => [
                'name' => 'Grupo Nexxees',
                'url' => 'https://gruponexxees.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial do Grupo Cruzeiro do Sul Educacional na Gupy.
            'cruzeiro-sul-educacional' => [
                'name' => 'Cruzeiro do Sul Educacional',
                'url' => 'https://cruzeirodosuleducacional.gupy.io/',
                'technology_only' => true,
            ],
        ],

        'targeted_companies' => [
            // Portal oficial da VLI Logística na Gupy.
            'vli-vagas-externas' => [
                'name' => 'VLI Logística',
                'url' => 'https://vli-vagas-externas.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            // Portal oficial da ISA ENERGIA BRASIL na Gupy.
            'isaenergiabrasil' => [
                'name' => 'ISA ENERGIA BRASIL',
                'url' => 'https://isaenergiabrasil.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],

            // Portal oficial da Crown Brasil (Crown Lift Trucks) na Gupy.
            'crownbrasil' => [
                'name' => 'Crown Brasil',
                'url' => 'https://crownbrasil.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'mtpbrasil' => [
                'name' => 'MTP Métodos e Tecnologia',
                'url' => 'https://mtpbrasil.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'aliare' => [
                'name' => 'Aliare',
                'url' => 'https://aliare.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'agriness' => [
                'name' => 'Agriness',
                'url' => 'https://agriness.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'fadami' => [
                'name' => 'Fadami',
                'url' => 'https://fadami.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'sidi' => [
                'name' => 'SiDi',
                'url' => 'https://sidi.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'fueltech' => [
                'name' => 'FuelTech',
                'url' => 'https://fueltech.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'ambevtech' => [
                'name' => 'Ambev Tech',
                'url' => 'https://ambevtech.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'claranet' => [
                'name' => 'Claranet',
                'url' => 'https://claranet.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'software' => [
                'name' => 'Software.com.br',
                'url' => 'https://software.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'gertec' => [
                'name' => 'Gertec Brasil',
                'url' => 'https://gertec.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'gaudium' => [
                'name' => 'Gaudium',
                'url' => 'https://gaudium.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'vtal' => [
                'name' => 'V.tal',
                'url' => 'https://vtal.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],

            'aurum' => [
                'name' => 'Aurum Software',
                'url' => 'https://aurum.gupy.io/',
                'career_page_url' => 'https://www.aurum.com.br/trabalhe-conosco/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'capemisa' => [
                'name' => 'CAPEMISA',
                'url' => 'https://capemisa.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'tim-brasil' => [
                'name' => 'TIM Brasil',
                'url' => 'https://vemprotime.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'gruporezende' => [
                'name' => 'Grupo Rezende',
                'url' => 'https://gruporezende.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'softexpert' => [
                'name' => 'SoftExpert',
                'url' => 'https://softexpert.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'softplan' => [
                'name' => 'Softplan',
                'url' => 'https://softplan.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'omie' => [
                'name' => 'Omie',
                'url' => 'https://carreirasomie.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'vexpenses' => [
                'name' => 'VExpenses',
                'url' => 'https://vexpenses.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'vindi' => [
                'name' => 'Vindi',
                'url' => 'https://vindi.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'pixeon' => [
                'name' => 'Pixeon',
                'url' => 'https://vemprapixeon.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'nuclea' => [
                'name' => 'Núclea',
                'url' => 'https://nuclea.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'benner' => [
                'name' => 'Benner',
                'url' => 'https://vemserbenner.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'viasoft' => [
                'name' => 'VIASOFT',
                'url' => 'https://viasoft.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'fcamara' => [
                'name' => 'FCamara',
                'url' => 'https://fcamara.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'encantech' => [
                'name' => 'Encantech (Lojas Renner S.A. - Tecnologia, Dados e Canais Digitais)',
                'url' => 'https://encantech.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'wiz-co' => [
                'name' => 'Wiz Co (Wiz Soluções)',
                'url' => 'https://wiz.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'daycoval-tech' => [
                'name' => 'Daycoval Tech',
                'url' => 'https://daycoval-tech.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'teltec-solutions' => [
                'name' => 'Teltec Solutions',
                'url' => 'https://teltecsolutions.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'qualitydigital' => [
                'technology_only' => true,
                'enabled' => true,
                'name' => 'Quality Digital',
                'url' => 'https://qualitydigital.gupy.io/',
            ],
            'montreal' => [
                'name' => 'Montreal',
                'url' => 'https://montreal.gupy.io/',
                // Piloto da coleta individual.
                'enabled' => true,
            ],
            'yaman' => [
                'name' => 'Yaman',
                'url' => 'https://vemprayaman.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'senaicetiqt' => [
                'name' => 'SENAI CETIQT',
                'url' => 'https://senaicetiqt.gupy.io/',
                'enabled' => true,
            ],
            'saipos' => [
                'name' => 'Saipos',
                'url' => 'https://saipos.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'melhorenvio' => [
                'name' => 'Melhor Envio',
                'url' => 'https://melhorenvio.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],

            'sbt' => [
                'name' => 'SBT',
                'url' => 'https://sejasbt.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],

            'athletico' => [
                'technology_only' => true,
                'enabled' => true,
                'name' => 'Club Athletico Paranaense',
                'url' => 'https://athletico.gupy.io/',
            ],

            'atletico-mineiro' => [
                'technology_only' => true,
                'enabled' => true,
                'name' => 'Clube Atlético Mineiro',
                'url' => 'https://galo.gupy.io/',
            ],
            'gran' => [
                'name' => 'GRAN',
                'url' => 'https://vemsergran.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'recordtv' => [
                'name' => 'Record TV (Grupo Record)',
                'url' => 'https://recordtv.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],

            'inventsoftware' => [
                'name' => 'Invent Software',
                'url' => 'https://inventsoftware.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],

            'softdesign' => [
                'name' => 'SoftDesign',
                'url' => 'https://softdesign.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
          
            // Portal oficial do Instituto de Pesquisas ELDORADO na Gupy.
            'instituto-eldorado' => [
                'name' => 'Instituto de Pesquisas ELDORADO',
                'url' => 'https://institutoeldorado.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],

            'spread' => [
                'name' => 'Spread Tecnologia',
                'url' => 'https://spread.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            // Portal oficial da Digibee na Gupy; monitoramento restrito a vagas de tecnologia.
            'digibee' => [
                'name' => 'Digibee',
                'url' => 'https://digibee.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            // Portal oficial de carreiras da Mercos na Gupy.
            'mercos' => [
                'name' => 'Mercos',
                'url' => 'https://mercos.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],

            // Portais oficiais adicionados para coleta individual e direcionada na Gupy.
            'bib' => [
                'name' => 'Banco Industrial do Brasil (BIB)',
                'url' => 'https://bib.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'ncs' => [
                'name' => 'Grupo ITG',
                'url' => 'https://ncs.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'pessemdor' => [
                'name' => 'Pés Sem Dor',
                'url' => 'https://pessemdor.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'agendaassessoria' => [
                'name' => 'Agenda Assessoria',
                'url' => 'https://agendaassessoria.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'cloudplusplus' => [
                'name' => 'CPP Digital',
                'url' => 'https://cloudplusplus.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'arteristecnologia' => [
                'name' => 'Arteris Tecnologia e Inovação',
                'url' => 'https://arteristecnologia.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'prophixlatam' => [
                'name' => 'Prophix Latam',
                'url' => 'https://prophixlatam.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'technomar' => [
                'name' => 'Technomar Engenharia',
                'url' => 'https://technomar.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'gntech' => [
                'name' => 'GnTech Exames',
                'url' => 'https://gntech.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'justsolutions' => [
                'name' => 'Just Solutions',
                'url' => 'https://justsolutions.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'b4a' => [
                'name' => 'B4A',
                'url' => 'https://b4a.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'iplace' => [
                'name' => 'iPlace',
                'url' => 'https://iplace.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'vemprasofist' => [
                'name' => 'Sofist',
                'url' => 'https://vemprasofist.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],

            // Portal oficial da Docket na Gupy.
            'docket' => [
                'name' => 'Docket',
                'url' => 'https://docket.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],

            // Portal oficial da Nelogica na Gupy.
            'nelogica' => [
                'name' => 'Nelogica',
                'url' => 'https://nelogica.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'akross' => [
                'name' => 'Akross',
                'url' => 'https://akross.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'algar' => [
                'name' => 'Algar Tech',
                'url' => 'https://algar.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'bemobi' => [
                'name' => 'Bemobi',
                'url' => 'https://bemobi.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'boavista' => [
                'name' => 'Boa Vista Tecnologia',
                'url' => 'https://boavista.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'cadastra' => [
                'name' => 'Cadastra',
                'url' => 'https://cadastra.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'cesar' => [
                'name' => 'CESAR',
                'url' => 'https://cesar.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'clearsale' => [
                'name' => 'ClearSale',
                'url' => 'https://clearsale.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'clickbus' => [
                'name' => 'ClickBus',
                'url' => 'https://clickbus.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'dock' => [
                'name' => 'Dock',
                'url' => 'https://dock.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'confitec' => [
                'name' => 'Confitec',
                'url' => 'https://confitec.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'convenia' => [
                'name' => 'Convenia',
                'url' => 'https://convenia.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'corebiz' => [
                'name' => 'Corebiz',
                'url' => 'https://corebiz.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'cortex' => [
                'name' => 'Cortex',
                'url' => 'https://cortex.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'creditas' => [
                'name' => 'Creditas',
                'url' => 'https://creditas.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'digio' => [
                'name' => 'Digio',
                'url' => 'https://digio.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'dotz' => [
                'name' => 'Dotz',
                'url' => 'https://dotz.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'gamersclub' => [
                'name' => 'Gamers Club',
                'url' => 'https://gamersclub.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'genial' => [
                'name' => 'Genial Investimentos',
                'url' => 'https://genial.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'invillia' => [
                'name' => 'Invillia',
                'url' => 'https://invillia.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'ishtecnologia' => [
                'name' => 'ISH Tecnologia',
                'url' => 'https://ishtecnologia.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'leega' => [
                'name' => 'Leega',
                'url' => 'https://leega.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'looqbox' => [
                'name' => 'Looqbox',
                'url' => 'https://looqbox.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'm4u' => [
                'name' => 'M4U',
                'url' => 'https://m4u.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'mandae' => [
                'name' => 'Mandaê',
                'url' => 'https://mandae.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'mobit' => [
                'name' => 'Mobit Tecnologia',
                'url' => 'https://mobit.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'movida' => [
                'name' => 'Movida',
                'url' => 'https://movida.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'mundiale' => [
                'name' => 'Mundiale',
                'url' => 'https://mundiale.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
                    'mundipagg' => [
                'name' => 'Mundipagg',
                'url' => 'https://mundipagg.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'nexxera' => [
                'name' => 'Nexxera',
                'url' => 'https://nexxera.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'nodis' => [
                'name' => 'Nodis',
                'url' => 'https://nodis.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'orizon' => [
                'name' => 'Orizon Valorização de Resíduos',
                'url' => 'https://orizon.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'padtec' => [
                'name' => 'Padtec',
                'url' => 'https://padtec.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            // Portal oficial do Grupo Cruzeiro do Sul Educacional na Gupy.
            'cruzeiro-sul-educacional' => [
                'name' => 'Cruzeiro do Sul Educacional',
                'url' => 'https://cruzeirodosuleducacional.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
        ],

        // Coleta individual (vacancies:collect-gupy-company). Vale para as empresas de
        // 'companies' e 'targeted_companies'. Cada uma é habilitada com 'enabled' => true.
        // A página inicial do board traz a lista de vagas inteira, sem paginação.
        'individual' => [
            'enabled_by_default' => true,
            'max_jobs' => 500,
            'request_delay_ms' => 500,
        ],

        'global' => [
            'page_size' => 50,
            'max_pages' => 60,
            'max_jobs' => 3000,
            'initial_lookback_days' => 60,
            'overlap_minutes' => 60,
            'request_delay_ms' => 250,
            'terms' => [
                'Supergasbras',
                'desenvolvedor',
                'desenvolvedora',
                'developer',
                'programador',
                'programadora',
                'software engineer',
                'backend',
                'back-end',
                'frontend',
                'front-end',
                'full stack',
                'analista de suporte',
                'suporte técnico',
                'help desk',
                'service desk',
                'infraestrutura',
                'analista de redes',
                'devops',
                'cloud',
                'QA',
                'quality assurance',
                'cibersegurança',
                'segurança da informação',
                'NOC',
                'SOC',
            ],
        ],
    ],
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

                    'cyncly' => [
                'base_url' => 'https://fa-ewdg-saasfaprod1.fa.ocs.oraclecloud.com',
                'site_number' => 'CynclyJobs',
                'site_name' => 'CynclyJobs',
                'name' => 'Cyncly (Promob)',
            ],
],
    ],

    'radartec' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,
    ],

    'derevo' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
    ],

    'ashby' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'nubank' => [
                'name' => 'Nubank',
            ],
            'truelogic' => [
                'name' => 'Truelogic',
            ],
            'latamcent' => [
                'name' => 'LatamCent',
            ],
            'constructor' => [
                'name' => 'Constructor',
            ],
            'openai' => [
                'name' => 'OpenAI',
            ],
            'hostinger' => [
                'name' => 'Hostinger',
            ],
            'toku' => [
                'name' => 'Toku',
            ],
        ],
    ],

    'geekhunter' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 50,
    ],

    'recrutai' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'grupobamaq' => [
                'name' => 'Grupo Bamaq',
                'domain' => 'grupobamaq.jobs.recrut.ai',
            ],

            'tpfengenharia' => [
                'name' => 'TPF Engenharia',
                'domain' => 'tpfengenharia.jobs.recrut.ai',
            ],

            'itrecruiter' => [
                'name' => 'iTRecruiter',
                'domain' => 'itrecruiter.jobs.recrut.ai',
            ],

            // Datum: portal oficial de carreiras na Recrut.AI.
            'datum' => [
                'name' => 'Datum',
                'domain' => 'datum.jobs.recrut.ai',
            ],
                    'petlove' => [
                'name' => 'Petlove',
                'domain' => 'petlove.jobs.recrut.ai',
            ],
],
    ],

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
],
    ],

    'zoho_recruit' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'spassu' => [
                'name' => 'Spassu',
                'page_name' => 'Careers',
                'remote_country' => 'BR',
            ],
        ],
    ],

    'totvs_ats' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 500,

        'companies' => [
            'vempratotvs' => [
                'name' => 'TOTVS',
                'url' => 'https://atracaodetalentos.totvs.app/vempratotvs/extended',
            ],

            'carreiratotvslinx' => [
                'name' => 'Linx',
                'url' => 'https://atracaodetalentos.totvs.app/carreiratotvslinx/extended',
            ],

            'elotech' => [
                'name' => 'Elotech',
                'url' => 'https://atracaodetalentos.totvs.app/elotech/extended',
            ],

            'vagasnetfive' => [
                'name' => 'Netfive',
                'url' => 'https://atracaodetalentos.totals.app/vagasnetfive',
            ],

            'vagasolor' => [
                'name' => 'Solor Tecnologia',
                'url' => 'https://atracaodetalentos.totvs.app/vagasolor',
            ],

            'performait' => [
                'name' => 'PERFORMA_IT',
                'url' => 'https://atracaodetalentos.totvs.app/performait/extended',
            ],

            'v8carreira' => [
                'name' => 'V8.TECH',
                'url' => 'https://atracaodetalentos.totvs.app/v8carreira',
            ],

            // Portal oficial de carreiras da Nava no TOTVS Talent.
            'nava' => [
                'name' => 'Nava | Tech for Business',
                'url' => 'https://atracaodetalentos.totvs.app/carreira/extended',
            ],
            'santos-fc' => [
                'name' => 'Santos Futebol Clube',
                'url' => 'https://atracaodetalentos.totvs.app/santosfc',
            ],
            // Portal oficial de carreiras da Adaptive Tecnologia no TOTVS ATS.
            'vemseradaptive' => [
                'name' => 'Adaptive Tecnologia',
                'url' => 'https://atracaodetalentos.totvs.app/vemseradaptive',
            ],
        ],
    ],

    'compleo' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'providerit' => [
                'name' => 'Provider IT',
            ],
            'ntconsult' => [
                'name' => 'NTConsult',
            ],
            // Portal oficial de carreiras da Finch Soluções na Compleo.
            'finchsolucoes' => [
                'name' => 'Finch Soluções',
            ],
        ],
    ],

    'jobconvo' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 110,

        'companies' => [
            'adecco' => [
                'name' => 'Adecco',
                'url' => 'https://app.jobconvo.com/pt-br/careers/Adecco/7b3711ce-e38f-4f76-ab5c-1fbef972c147/',
                'career_page_id' => '7b3711ce-e38f-4f76-ab5c-1fbef972c147',
            ],
        ],
    ],

    'solides' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 20,
        'page_size' => 25,

        'companies' => [
            'lwtecnologia' => [
                'name' => 'LW Tecnologia',
                'slug' => 'lwtecnologia',
                'url' => 'https://lwtecnologia.vagas.solides.com.br',
            ],

            'rarolabs' => [
                'name' => 'Raro Labs',
                'slug' => 'rarolabs',
                'url' => 'https://rarolabs.vagas.solides.com.br',
            ],

            'ateliware' => [
                'name' => 'Ateliware',
                'slug' => 'ateliware',
                'url' => 'https://ateliware.vagas.solides.com.br',
            ],

            'nethouserj' => [
                'name' => 'NHT FIBER LTDA',
                'slug' => 'nethouserj',
                'url' => 'https://nethouserj.vagas.solides.com.br',
            ],

            'animativa' => [
                'name' => 'ANIMATIVA',
                'slug' => 'animativa',
                'url' => 'https://vagas.solides.com.br',
            ],

            'magis5' => [
                'name' => 'Magis5',
                'slug' => 'recrutamentomagis5',
                'url' => 'https://recrutamentomagis5.vagas.solides.com.br',
            ],

            'aztecnologia' => [
                'name' => 'AZ TECNOLOGIA EM GESTÃO',
                'slug' => 'aztecnologia',
                'url' => 'https://aztecnologia.vagas.solides.com.br',
            ],

            'cashway' => [
                'name' => 'CashWay',
                'slug' => 'cashway',
                'url' => 'https://cashway.vagas.solides.com.br',
            ],

            'sondotecnica' => [
                'name' => 'SONDOTECNICA ENGENHARIA DE SOLOS S A',
                'slug' => 'sondotecnica',
                'url' => 'https://sondotecnica.vagas.solides.com.br',
            ],

            'grupoabril' => [
                'name' => 'Grupo Abril',
                'slug' => 'grupoabril',
                'url' => 'https://grupoabril.vagas.solides.com.br',
            ],

            'amlabs' => [
                'name' => 'AMLabs',
                'slug' => 'amlabsventures',
                'url' => 'https://amlabsventures.vagas.solides.com.br',
            ],

            'g4f' => [
                'name' => 'G4F',
                'slug' => 'g4f',
                'url' => 'https://g4f.vagas.solides.com.br',
            ],

            'fast2mine' => [
                'name' => 'FAST2 MINE',
                'slug' => 'fast2mine',
                'url' => 'https://fast2mine.vagas.solides.com.br',
            ],

            'flamengo' => [
                'name' => 'Clube de Regatas do Flamengo',
                'slug' => 'flamengo',
                'url' => 'https://flamengo.vagas.solides.com.br',
            ],
            'cruzeiro' => [
                'name' => 'Cruzeiro Esporte Clube SAF',
                'slug' => 'cruzeiro',
                'url' => 'https://cruzeiro.vagas.solides.com.br/',
            ],

            'sao-paulo-futebol-clube' => [
                'name' => 'São Paulo Futebol Clube',
                'slug' => 'saopaulofc',
                'url' => 'https://saopaulofc.vagas.solides.com.br/',
            ],

            'gremio' => [
                'name' => 'Grêmio Foot-Ball Porto Alegrense',
                'slug' => 'gremio',
                'url' => 'https://gremio.vagas.solides.com.br/',
            ],

            'fortaleza-ec' => [
                'name' => 'Fortaleza Esporte Clube SAF',
                'slug' => 'fortalezaesporteclubesaf',
                'url' => 'https://fortalezaesporteclubesaf.vagas.solides.com.br/',
            ],

            'botafogo' => [
                'name' => 'Botafogo de Futebol e Regatas',
                'slug' => 'botafogofr',
                'url' => 'https://botafogofr.vagas.solides.com.br',
            ],

            // Portal oficial de vagas da Robbu na Sólides.
            'robbu' => [
                'name' => 'Robbu',
                'slug' => 'robbu',
                'url' => 'https://robbu.vagas.solides.com.br',
            ],
            // Sólides Tecnologia: portal oficial de carreiras na Sólides Vagas.
            'solides-tecnologia' => [
                'name' => 'Sólides Tecnologia',
                'slug' => 'solides',
                'url' => 'https://solides.vagas.solides.com.br',
            ],
            // Portal oficial de vagas da Gsoft do Brasil na Sólides.
            'gsoft' => [
                'name' => 'Gsoft do Brasil',
                'slug' => 'gsoft',
                'url' => 'https://gsoft.vagas.solides.com.br',
            ],
            // Portal oficial de vagas da Logcomex na Sólides.
            'logcomex' => [
                'name' => 'Logcomex',
                'slug' => 'logcomex',
                'url' => 'https://logcomex.vagas.solides.com.br',
            ],
        ],
    ],

    'factorial' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 100,

        'companies' => [
            'ibrowse' => [
                'name' => 'Ibrowse Consultoria e Informatica Ltda',
                'url' => 'https://ibrowse.factorialhr.com.br',
            ],
        ],
    ],

    'quickin' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),

        'companies' => [
            'koin' => [
                'name' => 'Koin',
                'url' => 'https://jobs.quickin.io/koin/jobs',
            ],
            'evtit' => [
                'name' => 'EVT',
                'url' => 'https://jobs.quickin.io/evtit/jobs',
            ],
            'starta' => [
                'name' => 'Starta',
                'url' => 'https://jobs.quickin.io/starta/jobs',
            ],
            'infox' => [
                'name' => 'Infox Tecnologia',
                'url' => 'https://jobs.quickin.io/infox/jobs',
            ],
            'globalti' => [
                'name' => 'Global TI',
                'url' => 'https://jobs.quickin.io/globalti/jobs',
            ],
            'tec2cloud' => [
                'name' => 'Tec2Cloud',
                'url' => 'https://jobs.quickin.io/tec2cloud/jobs',
            ],
            'indt' => [
                'name' => 'INDT INNOVATION & TECH SERVICES',
                'url' => 'https://jobs.quickin.io/indt/jobs',
            ],
            'pantheon' => [
                'name' => 'Pantheon Inc.',
                'url' => 'https://jobs.quickin.io/pantheon/jobs/',
            ],
            'grupocriatto' => [
                'name' => 'Grupo Criatto',
                'url' => 'https://jobs.quickin.io/grupocriatto/jobs',
            ],
            'sinqia' => [
                'name' => 'Sinqia (Evertec Brasil)',
                'url' => 'https://jobs.quickin.io/sinqia/jobs',
            ],
            'paranabanco' => [
                'name' => 'Paraná Banco',
                'url' => 'https://jobs.quickin.io/paranabanco/jobs',
            ],
            'finayatech' => [
                'name' => 'Finaya',
                'url' => 'https://jobs.quickin.io/finayatech/jobs',
            ],
            'domvsit' => [
                'name' => 'DOMVS iT',
                'url' => 'https://jobs.quickin.io/domvsit/jobs',
            ],
            'qintess' => [
                'name' => 'Qintess (antiga Resource IT)',
                'url' => 'https://jobs.quickin.io/qintess/jobs',
            ],
            'nimbi' => [
                'name' => 'Nimbi',
                'url' => 'https://jobs.quickin.io/nimbi/jobs',
            ],
            'ipm' => [
                'name' => 'IPM Sistemas',
                'url' => 'https://jobs.quickin.io/ipm/jobs',
            ],
        ],
    ],

    'successfactors' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),

        'companies' => [
            'dafiti' => [
                'name' => 'Dafiti',
                'url' => 'https://career4.successfactors.com/career?company=Dafiti',
            ],
            'b3' => [
                'name' => 'B3',
                'url' => 'https://vagas.b3.com.br/viewalljobs/',
            ],
            'cpfl' => [
                'name' => 'CPFL Energia',
                'url' => 'https://vagas.cpfl.com.br/viewalljobs/',
            ],
            'taesa' => [
                'name' => 'TAESA',
                'url' => 'https://vagas.taesa.com.br/search/',
            ],
            'capgemini-br' => [
                'name' => 'Capgemini',
                'url' => 'https://jobs.capgemini.com/viewalljobs/',
            ],
            'gft' => [
                'name' => 'GFT Technologies',
                'url' => 'https://jobs.gft.com/Brazil/?locale=pt_BR',
            ],
            'gerdau' => [
                'name' => 'Gerdau',
                'url' => 'https://jobs.gerdau.com/viewalljobs/?locale=pt_BR',
            ],
            'mrs-logistica' => [
                'name' => 'MRS Logística',
                'url' => 'https://carreiras.mrs.com.br/viewalljobs/',
            ],
            'nestle' => [
                'name' => 'Nestlé',
                'url' => 'https://jobdetails.nestle.com/browse',
            ],
            'ey' => [
                'name' => 'EY',
                'url' => 'https://careers.ey.com/viewalljobs/?locale=pt_BR',
            ],
            'fujitsu' => [
                'name' => 'Fujitsu',
                'url' => 'https://www.jobs.global.fujitsu.com/viewalljobs/?locale=en_US',
            ],
        ],
    ],

    'bizneo' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),

        'companies' => [
            'veloe' => [
                'name' => 'Veloe',
                'url' => 'https://vagas.veloe.com.br/',
            ],
        ],
    ],

    'talentbrand' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),

        'companies' => [
            'vr-beneficios' => [
                'name' => 'VR Benefícios',
                'url' => 'https://app.talentbrand.com.br/c/vr-beneficios',
            ],
            // Portal oficial de carreiras da LiveMode na Talentbrand.
            'livemode' => [
                'name' => 'LiveMode',
                'url' => 'https://people.talentbrand.com.br/livemode',
            ],
        ],
    ],

    'jobylon' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'agiletv' => [
                'name' => 'AgileTV (Agile Content)',
                'company_id' => 2371,
                'url' => 'https://emp.jobylon.com/companies/2371-agiletv/',
            ],
        ],
    ],

    'plooral' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'lopes' => [
                'name' => 'Lopes Consultoria',
                'subdomain' => 'lopes',
            ],
            // Exact Sales: portal oficial de carreiras na Plooral/Enlizt.
            'exact-sales' => [
                'name' => 'Exact Sales',
                'subdomain' => 'exactsales',
            ],
            // Betha Sistemas: portal oficial de carreiras na Plooral/Enlizt.
            'betha' => [
                'name' => 'Betha Sistemas',
                'subdomain' => 'betha',
            ],
            // AltoQi: portal oficial de carreiras na Plooral/Enlizt.
            'altoqi' => [
                'name' => 'AltoQi',
                'subdomain' => 'grupoaltoqi',
            ],
        ],
    ],

    'vagas' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,

        'companies' => [
            'sgr' => [
                'name' => 'SGR',
                'url' => 'https://trabalheconosco.vagas.com.br/editoragloboeradio/oportunidades',
            ],
            'editora-globo' => [
                'name' => 'EDITORA GLOBO',
                'url' => 'https://trabalheconosco.vagas.com.br/editoragloboeradio/oportunidades',
            ],

            'vagas-com' => [
                'name' => 'Vagas.com',
                'url' => 'https://trabalheconosco.vagas.com.br/vagas',
            ],

        ],
    ],

    'nerdin' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 45,
        'max_jobs' => 500,
    ],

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

    'netvagas' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 2,
        'initial_lookback_days' => 60,
        'request_delay_ms' => 150,
        'terms' => [
            'desenvolvedor',
            'desenvolvedora',
            'programador',
            'software',
            'backend',
            'frontend',
            'full stack',
            'php',
            'laravel',
            'dotnet',
            'java',
            'python',
            'javascript',
            'analista de sistemas',
            'analista de suporte',
            'suporte técnico',
            'infraestrutura',
            'redes',
            'devops',
            'qa',
            'testes',
            'dados',
            'cloud',
            'segurança da informação',
            'noc',
            'soc',
        ],
    ],

    'riovagas' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'base_url' => 'https://riovagas.com.br',
        'max_pages' => 3,
        'max_jobs' => 80,
        'initial_lookback_days' => 60,
    ],

    // Agregador público: categoria de vagas de Informática/TI.
    'infojobs' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 5,
        'max_jobs' => 150,
    ],
    // Coleta pública da categoria de Informática/TI; evita a rota de busca bloqueada.
    'empregos_com_br' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 5,
        'max_jobs' => 100,
    ],

    'rjempregos' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'base_url' => 'https://rjempregos.net',
        'max_pages' => 5,
        'max_jobs' => 50,
    ],

    'levty' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 500,
    ],

    'bradesco_csod' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 500,

        'companies' => [
            'bradesco' => [
                'name' => 'Bradesco',
                'url' => 'https://bradesco.csod.com/ux/ats/careersite/1/home?c=bradesco',
                'site_number' => 1,
            ],
            'bradesco-seguros' => [
                'name' => 'Bradesco Seguros',
                'url' => 'https://bradesco.csod.com/ux/ats/careersite/3/home?c=bradesco',
                'site_number' => 3,
            ],
        ],
    ],

    'ibm' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 500,
    ],

    'microsoft' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 300,
    ],

    'eightfold' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 300,
        'initial_lookback_days' => 60,
        'request_delay_ms' => 150,
        'companies' => [
            'mercadolibre' => [
                'name' => 'Mercado Livre',
                'tenant' => 'mercadolibre',
                'domain' => 'mercadolibre.com',
                'career_url' => 'https://mercadolibre.eightfold.ai/careers',
            ],
            'ericsson' => [
                'name' => 'Ericsson',
                'tenant' => 'ericsson',
                'domain' => 'ericsson.com',
                'career_url' => 'https://jobs.ericsson.com/careers',
            ],
        ],
    ],

    'cwi' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
    ],

    'radancy' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 10,
        'max_jobs' => 200,
        'companies' => [
            'loreal' => [
                'name' => "L'Oréal",
                'url' => 'https://careers.loreal.com/en',
                'countries' => ['Brazil'],
                'technology_facet_name' => 'Professional Field',
                'technology_facet_value' => 'Tech & Data',
            ],
        ],
    ],

    'journy' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 10,
        'max_jobs' => 300,
        'initial_lookback_days' => 60,
        'request_delay_ms' => 150,

        'companies' => [
            'onebrain' => [
                'name' => 'Onebrain',
            ],
            'outforce' => [
                'name' => 'Outforce',
            ],
        ],
    ],

    'digitro' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 100,
        'listing_url' => 'https://digitro.com/trabalhe-conosco/',
    ],

    // ATS LG lugar de gente: Portal do Candidato.
    'lg_portal_candidato' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'companies' => [
            'ciss' => [
                'name' => 'CISS S.A.',
                'url' => 'https://prd-pc1.lg.com.br/Vagas/c/6C6ABB4D-4AA7-448F-9F0A-0CB9E95E0345/p/portaldocandidato/pt-BR/Busca/Index',
            ],
        ],
    ],

    // ATS Senior HCM: portais públicos do Portal do Candidato / Portal de Talentos.
    'senior_hcm' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'companies' => [
            'esporte-clube-bahia' => [
                'name' => 'Esporte Clube Bahia SAF',
                'url' => 'https://platform.senior.com.br/hcmrs/hcm/curriculo/?tenant=esporteclubebahiacombr&tenantdomain=esporteclubebahia.com.br#!/vacancies/list',
            ],
        ],
    ],

    // Portal ATS Convenia/Convagas. O coletor lê páginas públicas e dados JobPosting estruturados.
    'convenia' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 200,
        'companies' => [
            'atomic-solutions' => [
                'name' => 'Atomic Solutions',
                'url' => 'https://atomicsolutions.convagas.com.br/',
            ],
        ],
    ],

    // ATS Jobii: portal público utilizado pela South System.
    'jobii' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 300,
        'companies' => [
            'south-system' => [
                'name' => 'South System',
                'url' => 'https://vagas.jobii.com.br/vagas',
            ],
        ],
    ],

    // ATS TagguiRH: páginas públicas de vagas da Inlog e da Nexxera (Grupo Nexxees).
    'tagguirh' => [
        'max_jobs' => 200,
        'companies' => [
            'grupoinlog' => [
                'name' => 'Inlog',
                'url' => 'https://vagas.tagguirh.com.br/grupoinlog',
            ],
            'nexxera' => [
                'name' => 'Nexxera (Grupo Nexxees)',
                'url' => 'https://vagas.tagguirh.com.br/nexxera',
            ],
        ],
    ],

    'own_career_pages' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),

        'companies' => [
            // Portal próprio de vagas da Reavo.
            'reavo' => [
                'name' => 'Reavo',
                'url' => 'https://www.reavo.com.br/vagas/',
            ],

            // Página oficial de carreiras da Algorix, com listagem e detalhes de vagas.
            'algorix' => [
                'name' => 'Algorix',
                'url' => 'https://algorix.com/carreiras',
            ],

            // Página institucional oficial da Atomic Solutions; o portal de candidatura fica no ATS Convenia.
            'atomic-solutions' => [
                'name' => 'Atomic Solutions',
                'url' => 'https://www.atomicsolutions.com.br/pt-br/trabalhe-conosco',
            ],
            // Portal próprio de carreiras da ilegra; vagas de tecnologia em diferentes localidades.
            'ilegra' => [
                'name' => 'ilegra',
                'url' => 'https://vagas.ilegra.com/',
            ],

            // Página oficial de carreiras da Labcodes; sem ATS externo identificado.
            'labcodes' => [
                'name' => 'Labcodes',
                'url' => 'https://labcodes.com.br/careers',
            ],

            // Portal brasileiro de carreiras da Globant; coleta pelo adaptador de páginas próprias.
            'globant' => [
                'name' => 'Globant',
                'url' => 'https://career.globant.com/?country=BR',
            ],

            // Página oficial da Mouts TI; a listagem de vagas é exibida no site institucional.
            'mouts-ti' => [
                'name' => 'Mouts TI',
                'url' => 'https://mouts.info/',
            ],

            // Portal oficial de carreiras da SAP no Brasil.
            'sap' => [
                'name' => 'SAP',
                'url' => 'https://careers.sap.com/go/Brazil/8806901/',
            ],

            'senior-sistemas' => [
                'name' => 'Senior Sistemas',
                'url' => 'https://vemprasenior.portaldetalentos.senior.com.br/',
            ],

            // Página oficial de carreiras da Siscobra; formulário próprio, sem ATS externo confirmado.
            'siscobra' => [
                'name' => 'Siscobra',
                'url' => 'https://siscobra.com.br/vagas',
            ],

            'ey' => [
                'name' => 'EY',
                'url' => 'https://careers.ey.com/viewalljobs/?locale=pt_BR',
            ],

            'extreme-digital-solutions' => [
                'name' => 'Extreme Digital Solutions (EDS)',
                'url' => 'https://extremegroup.com.br/carreiras.html',
            ],

            // Agregador de vagas: consulta limitada à categoria Informática / TI.
            'jobbol' => [
                'name' => 'Jobbol (agregador de vagas de TI)',
                'url' => 'https://www.jobbol.com.br/areas/informatica-ti?nacional=1',
            ],

            'construcode' => [
                'name' => 'ConstruCode',
                'url' => 'https://site.construcode.com.br/quem-somos/',
            ],

            'talklink' => [
                'name' => 'Talklink',
                'url' => 'https://www.talklink.com.br/vagas',
            ],

            'eduqo' => [
                'name' => 'Eduqo',
                'url' => 'https://eduqo.com.br/talentos',
            ],

            'colmeia-cx' => [
                'name' => 'ColmeIA',
                'url' => 'https://colmeia.cx/carreiras/',
            ],

            'colmeia-tec' => [
                'name' => 'Colmeia Soluções em Tecnologia',
                'url' => 'https://colmeia.tec.br/trabalhe-conosco/',
            ],

            'colmeia-fortaleza' => [
                'name' => 'Colmeia',
                'url' => 'https://www.colmeia.com.br/contato/trabalhe-conosco/',
            ],

            // Página oficial de carreiras da Corbee; inclui vagas de desenvolvimento PHP/React.
            'corbee' => [
                'name' => 'Corbee',
                'url' => 'https://corbee.com.br/trabalhe-conosco-2/',
            ],

            // Portal próprio de carreiras da Dotkon; oportunidades de tecnologia e banco de talentos.
            'dotkon' => [
                'name' => 'Dotkon',
                'url' => 'https://carreiras.dotkon.co/vagas/',
            ],

            'cognizant' => [
                'name' => 'Cognizant',
                'url' => 'https://careers.cognizant.com/latam-pt/vagas/',
            ],

            'accenture' => [
                'name' => 'Accenture',
                'url' => 'https://www.accenture.com/br-pt/careers/jobsearch',
            ],

            'ntt-data' => [
                'name' => 'NTT DATA',
                'url' => 'https://careers.nttdata.com/br/pt/search-results',
            ],

            // Portal próprio de carreiras da New Way (tecnologia, WhatsApp e IA).
            'new-way' => [
                'name' => 'New Way',
                'url' => 'https://gonewway.ai/trabalhe-conosco/',
            ],

            // Página oficial de carreiras da Citel; vagas e banco de talentos no próprio domínio.
            'citel-software' => [
                'name' => 'Citel Software',
                'url' => 'https://www.citelsoftware.com.br/carreiras',
            ],

            // Portal oficial de vagas da UDS Tecnologia; plataforma própria em vagas.uds.com.br.
            'uds-tecnologia' => [
                'name' => 'UDS Tecnologia',
                'url' => 'https://vagas.uds.com.br/',
            ],

            // Página oficial de carreiras da Hands On Tecnologia.
            // O portal publica vagas e orienta candidatura por e-mail; a extração automática ainda requer validação.
            'hands-on' => [
                'name' => 'Hands On Tecnologia',
                'url' => 'https://handson-ti.com.br/carreira',
            ],

            // Portal global DXC: limitar a busca ao país Brasil; a validação
            // editorial de TI e senioridade permanece nos filtros do coletor.
            'dxc-technology' => [
                'name' => 'DXC Technology',
                'url' => 'https://careers.dxc.com/job-search-results/?country=Brazil',
            ],

            // Página oficial de vagas da Gredom Sistemas; candidatura por e-mail, sem ATS externo identificado.
            'gredom-sistemas' => [
                'name' => 'Gredom Sistemas',
                'url' => 'https://www.gredom.com.br/vagas',
            ],

            // Portal oficial de carreiras da CloudWalk; listagem própria de oportunidades.
            // Página oficial de carreiras da Ginga Labs; candidaturas divulgadas por formulários externos.
            'ginga-labs' => [
                'name' => 'Ginga Labs',
                'url' => 'https://www.gingalabs.com.br/trabalhe-conosco',
            ],

            // DUPLICADA (comentada, não excluída): 'cloudwalk' continua ativa em [own_career_pages > companies].
            // 'cloudwalk' => [
                // 'name' => 'CloudWalk',
                // 'url' => 'https://lp.cloudwalk.io/jobs',
            // ],

            // Portal oficial de carreiras da CloudWalk; listagem própria de oportunidades.
            'cloudwalk' => [
                'name' => 'CloudWalk',
                'url' => 'https://lp.cloudwalk.io/jobs',
            ],

            // Página oficial de carreiras da ITCODE Tech Systems; banco de talentos aberto, sem vagas anunciadas no momento.
            'itcode-tech-systems' => [
                'name' => 'ITCODE Tech Systems',
                'url' => 'https://www.itcodetech.com.br/trabalhe-conosco',
            ],
            // Página oficial de carreiras da Donuz; atualmente informa não haver vagas abertas.
            'donuz' => [
                'name' => 'Donuz',
                'url' => 'https://donuz.com.br/trabalhe-conosco',
            ],

            // Página oficial de carreiras da Softo; pool de talentos e oportunidades remotas.
            'softo' => [
                'name' => 'Softo',
                'url' => 'https://sof.to/pt-BR/for-talents',
            ],

            // Página oficial de carreiras da Espresso Labs; página própria, sem ATS externo identificado.
            'espresso-labs' => [
                'name' => 'Espresso Labs',
                'url' => 'https://espresso-labs.com/carreiras/',
            ],

            // Página oficial de carreiras da Mind Group; candidaturas por formulário próprio.
            'mind-group' => [
                'name' => 'Mind Group',
                'url' => 'https://mindconsulting.com.br/careers/',
            ],

            // Página oficial de oportunidades da Rem Soft Sistemas; manter a validação de data original do coletor.
            'rem-soft-sistemas' => [
                'name' => 'Rem Soft Sistemas',
                'url' => 'https://remsoft.com.br/trabalhe-conosco/',
            ],

            // Portal oficial de carreiras da PepsiCo Brasil. A coleta depende de JobPosting estruturado
            // e data original verificável na página pública de cada oportunidade.
            'pepsico' => [
                'name' => 'PepsiCo',
                'url' => 'https://www.pepsicojobs.com/brazil/jobs',
            ],

            // Portal público da InCicle na Recrutei; manter a validação de data original e o limite de 60 dias.
            'incicle' => [
                'name' => 'InCicle',
                'url' => 'https://jobs.recrutei.com.br/incicle',
            ],

            // Portal público da DQR Tech na Recrutei; manter os filtros de data e elegibilidade do coletor.
            'dqr-tech' => [
                'name' => 'DQR Tech',
                'url' => 'https://jobs.recrutei.com.br/dqr-tech',
            ],

            // Portal próprio de carreiras da DBC Company; a coleta mantém a validação de data original e o limite de 60 dias.

            'teros' => [
                'name' => 'Teros',
                'url' => 'https://teros.com.br/empresa/trabalhe-conosco',
            ],

            // Página oficial de carreiras da KCMS; divulga vagas de desenvolvimento e suporte.
            'kcms' => [
                'name' => 'KCMS',
                'url' => 'https://www.kcms.com.br/trabalhe-conosco/',
            ],

            'dbc-company' => [
                'name' => 'DBC Company',
                'url' => 'https://vagas.dbccompany.com.br/',
            ],

            // Portal oficial de carreiras da Accerte, com listagem pública de oportunidades.
            'accerte' => [
                'name' => 'Accerte',
                'url' => 'https://carreiras.accerte.com.br/',
            ],
            // Portal oficial de oportunidades profissionais da Impulso.
            // O coletor importa somente vagas com JobPosting e data original verificável.
            'impulso' => [
                'name' => 'Impulso',
                'url' => 'https://impulso.team/para-profissionais/oportunidades/',
            ],
            // Portal próprio de vagas da Cayena; a página lista oportunidades abertas por área.
            'cayena' => [
                'name' => 'Cayena',
                'url' => 'https://cayena.com/vagas/',
            ],

            // Portais oficiais de carreira com página pública confirmada.
            'fiap' => [
                'name' => 'FIAP',
                'url' => 'https://www.fiap.com.br/trabalhe-conosco/',
            ],
            'frete-com' => [
                'name' => 'Frete.com',
                'url' => 'https://www.frete.com/trabalhar-na-frete',
            ],
            'nstech' => [
                'name' => 'NStech',
                'url' => 'https://nstech.com.br/carreiras/',
            ],
            'neoway' => [
                'name' => 'Neoway',
                'url' => 'https://www.neoway.com.br/carreiras',
            ],
            'final-level' => [
                'name' => 'Final Level',
                'url' => 'https://www.finallevel.com.br/carreiras/',
            ],
            'peers' => [
                'name' => 'Peers',
                'url' => 'https://jobs.digai.ai/pt-BR/careers/peers',
            ],

            'dotkom' => [
                'name' => 'Dotkom',
                'url' => 'https://www.dotkom.com.br/trabalhe-conosco/',
            ],
            'iclouds-sistemas-web' => [
                'name' => 'iClouds Sistemas Web',
                'url' => 'https://www.iclouds.com.br/quem-somos',
            ],

        ],
    ],

    'smartrecruiters' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs' => 500,

        'companies' => [
            // Portal oficial de carreiras da Bosch Brasil.
            'BoschGroup' => [
                'name' => 'Bosch Group',
            ],
        ],
    ],
    'programathor' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 5,
        'max_jobs' => 150,
        'initial_lookback_days' => 60,
        'request_delay_ms' => 200,
    ],

    'abler' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_pages' => 250,
        'page_size' => 12,
        'max_jobs' => 3000,
        'initial_lookback_days' => 60,
    ],
];
