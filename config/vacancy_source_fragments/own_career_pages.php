<?php

return [
    'own_career_pages' => [
        'ca_bundle' => env('VACANCY_CA_BUNDLE'),

        'companies' => [
            // Portal corporativo da Ingram Micro; a BRLink é sua unidade de negócios de Cloud no Brasil.
            'brlink-ingram-micro' => [
                'name' => 'BRLink (Ingram Micro)',
                'url' => 'https://careers.ingrammicro.com/en/locations/latam/brazil/',
            ],
            // Página oficial de vagas da Ratto; os detalhes incluem data original e não usam JSON-LD.
            // Portal oficial de vagas da Squadra Digital; detalhes individuais são validados pelo parser de JobPosting.
            'squadra-digital' => [
                'name' => 'Squadra Digital',
                'url' => 'https://www.squadra.com.br/vagas',
            ],
            // Portal próprio de carreiras da Mirante Tecnologia; manter apenas datas originais verificáveis.
            'mirante-tecnologia' => [
                'name' => 'Mirante Tecnologia',
                'url' => 'https://www.mirante.net.br/oportunidades/',
            ],

            'ratto' => [
                'name' => 'Ratto Software',
                'url' => 'https://ratto.co/vagas',
            ],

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

            // Portal público de oportunidades do CITS (publicações de vagas no site oficial).
            'cits' => [
                'name' => 'CITS',
                'url' => 'https://www.cits.br/category/vaga/',
            ],

            // Portal de vagas da Visionnaire hospedado no ATS Abler.
            'visionnaire' => [
                'name' => 'Visionnaire',
                'url' => 'https://visionnaire.abler.com.br/',
            ],

            // Página oficial de oportunidades da FITec Labs.
            'fitec' => [
                'name' => 'FITec Labs',
                'url' => 'https://www.fiteclabs.org.br/',
            ],

            // Página oficial de recrutamento e banco de talentos da SGBr Sistemas.
            'sgbr' => [
                'name' => 'SGBr Sistemas',
                'url' => 'https://trabalhe-conosco.sgbr.com.br/',
            ],

            // Portal oficial de carreiras da Foursys; as oportunidades são publicadas no LinkedIn.
            'foursys' => [
                'name' => 'Foursys',
                'url' => 'https://foursys.com.br/carreiras',
            ],

            // Página oficial de carreiras da Bueno & Maestri.
            'bueno-maestri' => [
                'name' => 'Bueno & Maestri',
                'url' => 'https://buenomaestri.com/carreiras',
            ],

            // Página oficial de carreiras da Dotkom; vagas e banco de talentos no próprio site.
            'dotkom' => [
                'name' => 'Dotkom',
                'url' => 'https://www.dotkom.com.br/trabalhe-conosco/',
            ],

            // Página institucional da iClouds com seção de carreiras e banco de talentos.
            'iclouds-sistemas-web' => [
                'name' => 'iClouds Sistemas Web',
                'url' => 'https://www.iclouds.com.br/quem-somos',
            ],

            // Portal oficial de carreiras da Soluti Digital.
            'soluti-digital' => [
                'name' => 'Soluti Digital',
                'url' => 'https://euquerosersoluti.com.br/',
            ],

            // Portais públicos de vagas da Recrutei; a coleta depende de conteúdo estruturado acessível sem token.
            'bomtrato' => [
                'name' => 'Bomtrato',
                'url' => 'https://jobs.recrutei.com.br/bomtrato/vacancies',
            ],
            'lello' => [
                'name' => 'Lello',
                'url' => 'https://jobs.recrutei.com.br/lello',
            ],
        ],
    ],
];