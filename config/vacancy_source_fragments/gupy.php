<?php

return [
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

            // Portal oficial do Grupo Bancorbrás na Gupy.
            'bancorbras' => [
                'name' => 'Grupo Bancorbrás',
                'url' => 'https://bancorbras.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial da VLI Logística na Gupy.
            'vli-vagas-externas' => [
                'name' => 'VLI Logística',
                'url' => 'https://vli-vagas-externas.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],

            // Portal oficial da DB (antiga DBServer) na Gupy.
            'db' => [
                'name' => 'DB',
                'url' => 'https://db.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial do Grupo OLX na Gupy.
            'grupo-olx' => [
                'name' => 'Grupo OLX',
                'url' => 'https://vemsergrupoolx.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial da VECTOR (Vector Business Services) na Gupy.
            'vector-unitech' => [
                'name' => 'Vector Business Services',
                'url' => 'https://vector-unitech.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial da Econet Editora Empresarial na Gupy.
            'econet' => [
                'name' => 'Econet Editora Empresarial',
                'url' => 'https://econet.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial de carreiras da Tray na Gupy.
            'tray' => [
                'name' => 'Tray Plataforma de E-commerce',
                'url' => 'https://tray.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial da Tempo (Tempo Assist) na Gupy.
            'tempo-assist' => [
                'name' => 'Tempo Assist',
                'url' => 'https://tempo.gupy.io/',
                'technology_only' => true,
            ],
            // DUPLICADA (comentada, não excluída): 'venhasersafra' continua ativa em [gupy > targeted_companies].
            // 'venhasersafra' => [
                // 'name' => 'Banco Safra',
                // 'url' => 'https://venhasersafra.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'targetsistemas' continua ativa em [gupy > targeted_companies].
            // 'targetsistemas' => [
                // 'name' => 'Target Sistemas',
                // 'url' => 'https://targetsistemas.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'tecban' continua ativa em [gupy > targeted_companies].
            // 'tecban' => [
                // 'name' => 'Tecban',
                // 'url' => 'https://tecban.gupy.io/',
                // 'technology_only' => true,
            // ],
            // Portal oficial de carreiras da TBForte na Gupy.
            'tbforte' => [
                'name' => 'TBForte',
                'url' => 'https://tbforte.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial de carreiras da Vision Cybersecurity na Gupy.
            'vision-cybersecurity' => [
                'name' => 'Vision Cybersecurity',
                'url' => 'https://visioncybersecurity.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial de carreiras da Omni&co Tech na Gupy.
            'omnitech' => [
                'name' => 'Omni&co Tech',
                'url' => 'https://omnitech.gupy.io/',
                'technology_only' => true,
            ],
            // DUPLICADA (comentada, não excluída): 'telemont' continua ativa em [gupy > targeted_companies].
            // 'telemont' => [
                // 'name' => 'Telemont',
                // 'url' => 'https://telemont.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'truckpad' continua ativa em [gupy > targeted_companies].
            // 'truckpad' => [
                // 'name' => 'TruckPad',
                // 'url' => 'https://truckpad.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'webjump' continua ativa em [gupy > targeted_companies].
            // 'webjump' => [
                // 'name' => 'Webjump',
                // 'url' => 'https://webjump.gupy.io/',
                // 'technology_only' => true,
            // ],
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
            // DUPLICADA (comentada, não excluída): 'tokiomarine' continua ativa em [gupy > targeted_companies].
            // 'tokiomarine' => [
                // 'name' => 'Tokio Marine',
                // 'url' => 'https://tokiomarine.gupy.io/',
                // 'technology_only' => true,
                // 'enabled' => true,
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
            // Portal do Grupo Yamaha Brasil, que também divulga vagas do Banco Yamaha.
            // DUPLICADA (comentada, não excluída): 'banco-yamaha' continua ativa em [gupy > targeted_companies].
            // 'banco-yamaha' => [
                // 'name' => 'Banco Yamaha Motor do Brasil',
                // 'url' => 'https://yamaha.gupy.io/',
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
            // DUPLICADA (comentada, não excluída): 'pagarme' continua ativa em [gupy > targeted_companies].
            // 'pagarme' => [
                // 'name' => 'Pagar.me',
                // 'url' => 'https://pagarme.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'phoebus' continua ativa em [gupy > targeted_companies].
            // 'phoebus' => [
                // 'name' => 'Phoebus',
                // 'url' => 'https://phoebus.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'pitzi' continua ativa em [gupy > targeted_companies].
            // 'pitzi' => [
                // 'name' => 'Pitzi',
                // 'url' => 'https://pitzi.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'positivo' continua ativa em [gupy > targeted_companies].
            // 'positivo' => [
                // 'name' => 'Positivo',
                // 'url' => 'https://positivo.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'sciensa' continua ativa em [gupy > targeted_companies].
            // 'sciensa' => [
                // 'name' => 'Sciensa',
                // 'url' => 'https://sciensa.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'zenvia' continua ativa em [gupy > targeted_companies].
            // 'zenvia' => [
                // 'name' => 'Zenvia',
                // 'url' => 'https://zenvia.gupy.io/',
                // 'technology_only' => true,
            // ],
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
            // DUPLICADA (comentada, não excluída): 'fastshop' continua ativa em [gupy > targeted_companies].
            // 'fastshop' => [
                // 'name' => 'Fast Shop',
                // 'url' => 'https://fastshop.gupy.io/',
                // 'technology_only' => true,
                // 'enabled' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'hdiseguros' continua ativa em [gupy > targeted_companies].
            // 'hdiseguros' => [
                // 'name' => 'HDI Seguros',
                // 'url' => 'https://hdiseguros.gupy.io/',
                // 'technology_only' => true,
                // 'enabled' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'asaplog' continua ativa em [gupy > targeted_companies].
            // 'asaplog' => [
                // 'name' => 'ASAP Log',
                // 'url' => 'https://asaplog.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'maisaedu-tech' continua ativa em [gupy > targeted_companies].
            // 'maisaedu-tech' => [
                // 'name' => '+A Educação Tech',
                // 'url' => 'https://maisaedu-tech.gupy.io/',
                // 'technology_only' => true,
            // ],
            // DUPLICADA (comentada, não excluída): 'anotaai' continua ativa em [gupy > targeted_companies].
            // 'anotaai' => [
                // 'name' => 'Anota AI',
                // 'url' => 'https://anotaai.gupy.io/',
                // 'technology_only' => true,
                // 'enabled' => true,
            // ],
            // Portal oficial da S.I.N. Sistema de Implante na Gupy.
            'vemprasin' => [
                'name' => 'S.I.N. Sistema de Implante S.A.',
                'url' => 'https://vemprasin.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial da Fortlev na Gupy.
            'fortlev' => [
                'name' => 'FORTLEV',
                'url' => 'https://fortlev.gupy.io/',
                'technology_only' => true,
            ],
            // Portal oficial da Âmbar Energia na Gupy.
            'ambarenergia' => [
                'name' => 'Âmbar Energia',
                'url' => 'https://ambarenergia.gupy.io/',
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
            // Portal oficial da DB (antiga DBServer) na Gupy.
            'db' => [
                'name' => 'DB',
                'url' => 'https://db.gupy.io/',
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

            // Portal oficial do Grupo Bancorbrás na Gupy.
            'bancorbras' => [
                'name' => 'Grupo Bancorbrás',
                'url' => 'https://bancorbras.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'grupo-olx' => [
                'name' => 'Grupo OLX',
                'url' => 'https://vemsergrupoolx.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'vector-unitech' => [
                'name' => 'Vector Business Services',
                'url' => 'https://vector-unitech.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'econet' => [
                'name' => 'Econet Editora Empresarial',
                'url' => 'https://econet.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'vemprasin' => [
                'name' => 'S.I.N. Sistema de Implante S.A.',
                'url' => 'https://vemprasin.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'fortlev' => [
                'name' => 'FORTLEV',
                'url' => 'https://fortlev.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'venhasersafra' => [
                'name' => 'Banco Safra',
                'url' => 'https://venhasersafra.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'ambarenergia' => [
                'name' => 'Âmbar Energia',
                'url' => 'https://ambarenergia.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'targetsistemas' => [
                'name' => 'Target Sistemas',
                'url' => 'https://targetsistemas.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'tecban' => [
                'name' => 'Tecban',
                'url' => 'https://tecban.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'telemont' => [
                'name' => 'Telemont',
                'url' => 'https://telemont.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'truckpad' => [
                'name' => 'TruckPad',
                'url' => 'https://truckpad.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'webjump' => [
                'name' => 'Webjump',
                'url' => 'https://webjump.gupy.io/',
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
            'banco-yamaha' => [
                'name' => 'Banco Yamaha Motor do Brasil',
                'url' => 'https://yamaha.gupy.io/',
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
            'pagarme' => [
                'name' => 'Pagar.me',
                'url' => 'https://pagarme.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'phoebus' => [
                'name' => 'Phoebus',
                'url' => 'https://phoebus.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'pitzi' => [
                'name' => 'Pitzi',
                'url' => 'https://pitzi.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'positivo' => [
                'name' => 'Positivo',
                'url' => 'https://positivo.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'sciensa' => [
                'name' => 'Sciensa',
                'url' => 'https://sciensa.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'zenvia' => [
                'name' => 'Zenvia',
                'url' => 'https://zenvia.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],

            // Empresas do ecossistema Imagem Tecnologia com portais Gupy próprios confirmados.
            'atmis-gestao' => [
                'name' => 'Atmis Gestão',
                'url' => 'https://gestao.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'kaffa-tech' => [
                'name' => 'Kaffa Tech',
                'url' => 'https://kaffa.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'vunox' => [
                'name' => 'Vunox',
                'url' => 'https://vunox.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],

            // Portais oficiais da Fast Shop e HDI Seguros confirmados na Gupy.
            'fastshop' => [
                'name' => 'Fast Shop',
                'url' => 'https://fastshop.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'hdiseguros' => [
                'name' => 'HDI Seguros',
                'url' => 'https://hdiseguros.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'anotaai' => [
                'name' => 'Anota AI',
                'url' => 'https://anotaai.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'asaplog' => [
                'name' => 'ASAP Log',
                'url' => 'https://asaplog.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'maisaedu-tech' => [
                'name' => '+A Educação Tech',
                'url' => 'https://maisaedu-tech.gupy.io/',
                'technology_only' => true,
                'enabled' => true,
            ],
            'tokiomarine' => [
                'name' => 'Tokio Marine',
                'url' => 'https://tokiomarine.gupy.io/',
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
];
