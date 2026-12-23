<?php

return [
    'inhire' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),
        'max_jobs_per_tenant' => 200,
        'max_jobs_total' => 3000,
        'request_delay_ms' => 150,
        'companies' => [
            // Portal oficial de carreiras do SIDIA Instituto de Ciência e Tecnologia na InHire.
            'sidia' => [
                'name' => 'SIDIA Instituto de Ciência e Tecnologia',
                'tenant' => 'sidia',
                'url' => 'https://sidia.inhire.app/sidia/vagas',
            ],
            // Portais oficiais confirmados da PM3 e da Unitech.
            // Portal oficial de carreiras da Paipe na InHire.
            'paipe' => [
                'name' => 'Paipe',
                'tenant' => 'paipe',
                'url' => 'https://carreira.inhire.com.br/carreiras/paipe/',
            ],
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
            // Portal oficial de carreiras da EloGroup, vinculado no site institucional.
            'elogroup' => [
                'name' => 'EloGroup',
                'tenant' => 'elogroup',
                'url' => 'https://elogroup.inhire.app/vagas',
            ],


            // Portais oficiais de carreiras confirmados para monitoramento na InHire.
            'brq' => [
                'name' => 'BRQ Digital Solutions',
                'tenant' => 'brq',
                'url' => 'https://brq.inhire.app/vagas',
            ],
            'contaazul' => [
                'name' => 'Conta Azul',
                'tenant' => 'contaazul',
                'url' => 'https://contaazul.inhire.app/vagas',
            ],
            'objective' => [
                'name' => 'Objective',
                'tenant' => 'objective',
                'url' => 'https://objective.inhire.app/vagas',
            ],
            'radix' => [
                'name' => 'Radix Engenharia e Software',
                'tenant' => 'radix',
                'url' => 'https://radix.inhire.app/vagas',
            ],
            // Portal oficial de carreiras do Banco Pine na InHire.
            'bancopine' => [
                'name' => 'Banco Pine',
                'tenant' => 'bancopine',
                'url' => 'https://carreira.inhire.com.br/carreiras/bancopine/',
            ],
            // Trillia (antiga operação de carreiras Neoway): portal público InHire.
            'trillia' => [
                'name' => 'Trillia',
                'tenant' => 'neoway',
                'url' => 'https://neoway.inhire.app/vagas',
            ],
            // Grupo GCB: portal oficial InHire confirmado em anúncios da empresa.
            'grupogcb' => [
                'name' => 'Grupo GCB',
                'tenant' => 'grupogcb',
                'url' => 'https://grupogcb.inhire.app/vagas',
            ],
            // Portal oficial de carreiras da Opentech; página institucional aponta para este tenant InHire.
            'opentech' => [
                'name' => 'Opentech',
                'tenant' => 'opentech',
                'url' => 'https://nstech.inhire.app/opentech/vagas',
            ],
            // Grupo Protege: portal público de carreiras confirmado na InHire.
            'grupo-protege' => [
                'name' => 'Grupo Protege',
                'tenant' => 'grupoprotege',
                'url' => 'https://grupoprotege.inhire.app/vagas',
            ],
            // Portais oficiais de carreiras da Mesha e da Ponce Tech.
            'mesha' => [
                'name' => 'Mesha',
                'tenant' => 'mesha',
                'url' => 'https://carreira.inhire.com.br/carreiras/mesha/',
            ],
            'poncetech' => [
                'name' => 'Ponce Tech',
                'tenant' => 'poncetech',
                'url' => 'https://poncetech.inhire.app/vagas',
            ],
        ],
    ],
];
