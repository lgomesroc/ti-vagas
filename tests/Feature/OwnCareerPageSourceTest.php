<?php

namespace Tests\Feature;

use App\Sources\BizneoSource;
use App\Sources\OwnCareerPageSource;
use App\Sources\SuccessFactorsSource;
use App\Sources\TalentbrandSource;
use App\Services\VacancyLocationFilter;
use App\Services\VacancySourceFactory;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OwnCareerPageSourceTest extends TestCase
{
    public function test_brlink_is_registered_through_ingram_micro_brazil_careers_portal(): void
    {
        $company = config('vacancy_sources.own_career_pages.companies.brlink-ingram-micro');

        $this->assertSame('BRLink (Ingram Micro)', $company['name']);
        $this->assertSame(
            'https://careers.ingrammicro.com/en/locations/latam/brazil/',
            $company['url']
        );
    }

    public function test_squadra_digital_official_vacancies_page_is_registered(): void
    {
        $company = config('vacancy_sources.own_career_pages.companies.squadra-digital');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';

        $this->assertSame('Squadra Digital', $company['name']);
        $this->assertSame('https://www.squadra.com.br/vagas', $company['url']);
        $this->assertSame($company, $fragment['own_career_pages']['companies']['squadra-digital']);

        $sources = app(VacancySourceFactory::class)->all();
        $this->assertArrayHasKey('career-page:squadra-digital', $sources);
        $this->assertInstanceOf(OwnCareerPageSource::class, $sources['career-page:squadra-digital']);
    }

    public function test_mirante_tecnologia_official_career_page_is_registered(): void
    {
        $company = config('vacancy_sources.own_career_pages.companies.mirante-tecnologia');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';

        $this->assertSame('Mirante Tecnologia', $company['name']);
        $this->assertSame('https://www.mirante.net.br/oportunidades/', $company['url']);
        $this->assertSame($company, $fragment['own_career_pages']['companies']['mirante-tecnologia']);

        $sources = app(VacancySourceFactory::class)->all();
        $this->assertArrayHasKey('career-page:mirante-tecnologia', $sources);
        $this->assertInstanceOf(OwnCareerPageSource::class, $sources['career-page:mirante-tecnologia']);
    }

    public function test_it_ignores_a_career_page_without_job_postings(): void
    {
        Http::fake([
            'https://careers.example.com' => Http::response('<html><body><h1>Trabalhe conosco</h1></body></html>', 200),
        ]);

        $source = new OwnCareerPageSource(
            companyKey: 'example',
            companyName: 'Empresa Exemplo',
            url: 'https://careers.example.com',
        );

        $this->assertSame('career-page:example', $source->name());
        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_it_ignores_generic_page_publication_dates_without_jobposting_date_posted(): void
    {
        Http::fake([
            'https://careers.example.com' => Http::response(
                '<html><body><a href="/jobs/123">Desenvolvedor PHP Júnior</a></body></html>',
                200
            ),
            'https://careers.example.com/jobs/123' => Http::response(<<<'HTML'
                <html>
                    <head>
                        <meta property="article:published_time" content="2026-11-29T10:00:00Z">
                        <script type="application/ld+json">
                            {
                                "@context": "https://schema.org",
                                "@type": "JobPosting",
                                "title": "Desenvolvedor PHP Júnior",
                                "description": "Desenvolvimento de aplicações PHP e Laravel.",
                                "datePublished": "2026-11-29T10:00:00Z"
                            }
                        </script>
                    </head>
                    <body>
                        <h1>Desenvolvedor PHP Júnior</h1>
                        <p>Publicada em 29/11/2026</p>
                    </body>
                </html>
                HTML, 200
            ),
        ]);

        $source = new OwnCareerPageSource(
            companyKey: 'example',
            companyName: 'Empresa Exemplo',
            url: 'https://careers.example.com',
        );

        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_it_collects_3corp_career_detail_pages_without_json_ld(): void
    {
        Http::fake([
            'https://www.3corp.com.br/vagas' => Http::response(
                '<html><body><a href="/vaga-de-emprego/tecnico-de-suporte-presencial-em-sao-paulo-liberdade-/105">Técnico de Suporte (Presencial em São Paulo- Liberdade)</a></body></html>',
                200
            ),
            'https://www.3corp.com.br/vaga-de-emprego/tecnico-de-suporte-presencial-em-sao-paulo-liberdade-/105' => Http::response(
                '<html><body><main><h1>Técnico de Suporte (Presencial em São Paulo- Liberdade)</h1><p>Nível hierárquico: Técnico</p><p>Atividades: manutenção preventiva de equipamentos de hardware, monitoramento, configuração e suporte ao usuário. Requisitos: experiência em telefonia IP e VOIP. Desde: 01/09/2026</p></main></body></html>',
                200
            ),
        ]);

        $source = new OwnCareerPageSource(
            companyKey: '3corp-technology',
            companyName: '3CORP Technology',
            url: 'https://www.3corp.com.br/vagas',
        );

        $vacancies = collect($source->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('Técnico de Suporte (Presencial em São Paulo- Liberdade)', $vacancies->first()['title']);
        $this->assertSame('https://www.3corp.com.br/vaga-de-emprego/tecnico-de-suporte-presencial-em-sao-paulo-liberdade-/105', $vacancies->first()['application_url']);
        $this->assertSame('2026-09-01T00:00:00+00:00', $vacancies->first()['original_published_at']);
    }

    public function test_it_collects_ratto_vacancies_from_individual_pages_without_json_ld(): void
    {
        Http::fake([
            'https://ratto.co/vagas' => Http::response(
                '<html><body><a href="/vagas/software-engineer">Senior Software Engineer (.Net + Angular) – Remoto</a></body></html>',
                200
            ),
            'https://ratto.co/vagas/software-engineer' => Http::response(
                '<html><body><main><h1>Senior Software Engineer (.Net + Angular) – Remoto</h1><p>Remoto PJ Senior. Publicada em 02/12/2026.</p><p>Desenvolvimento e evolução de soluções de software com C#, .NET Framework, APIs e Angular. Responsabilidades incluem testes automatizados, CI/CD, bancos relacionais, arquitetura e sustentação de aplicações.</p></main></body></html>',
                200
            ),
        ]);

        $company = config('vacancy_sources.own_career_pages.companies.ratto');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';

        $this->assertSame('Ratto Software', $company['name']);
        $this->assertSame('https://ratto.co/vagas', $company['url']);
        $this->assertSame($company, $fragment['own_career_pages']['companies']['ratto']);

        $sources = app(VacancySourceFactory::class)->all();
        $this->assertArrayHasKey('career-page:ratto', $sources);
        $this->assertInstanceOf(OwnCareerPageSource::class, $sources['career-page:ratto']);

        $vacancies = collect($sources['career-page:ratto']->fetch());

        Http::assertSent(fn ($request) => $request->url() === 'https://ratto.co/vagas/software-engineer');
        $this->assertCount(1, $vacancies);
        $this->assertSame('Senior Software Engineer (.Net + Angular) – Remoto', $vacancies->first()['title']);
        $this->assertSame('Ratto Software', $vacancies->first()['company']);
        $this->assertSame('Remoto, Brasil', $vacancies->first()['location']);
        $this->assertSame('PJ', $vacancies->first()['employment_type']);
        $this->assertSame('2026-12-02T00:00:00+00:00', $vacancies->first()['original_published_at']);
    }

    public function test_bizneo_successfactors_and_talentbrand_wrappers_keep_their_source_names(): void
    {
        $this->assertSame(
            'bizneo-bizneo-example',
            (new BizneoSource('example', 'Empresa Exemplo', 'https://careers.example.com'))->name()
        );
        $this->assertSame(
            'successfactors-example',
            (new SuccessFactorsSource('example', 'Empresa Exemplo', 'https://careers.example.com'))->name()
        );
        $this->assertSame(
            'talentbrand-talentbrand-example',
            (new TalentbrandSource('example', 'Empresa Exemplo', 'https://careers.example.com'))->name()
        );
    }

    public function test_eds_and_dxc_official_career_pages_are_registered(): void
    {
        $eds = config('vacancy_sources.own_career_pages.companies.extreme-digital-solutions');
        $dxc = config('vacancy_sources.own_career_pages.companies.dxc-technology');

        $this->assertSame('Extreme Digital Solutions (EDS)', $eds['name']);
        $this->assertSame('https://extremegroup.com.br/carreiras.html', $eds['url']);

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';
        $fragmentEds = $fragment['own_career_pages']['companies']['extreme-digital-solutions'];

        $this->assertSame($eds, $fragmentEds);
        $this->assertSame('DXC Technology', $dxc['name']);
        $this->assertSame('https://careers.dxc.com/job-search-results/?country=Brazil', $dxc['url']);
    }

    public function test_ilegra_official_career_page_is_registered_and_indaiatuba_hybrid_location_passes_collection_filter(): void
    {
        $ilegra = config('vacancy_sources.own_career_pages.companies.ilegra');

        $this->assertSame('ilegra', $ilegra['name']);
        $this->assertSame('https://vagas.ilegra.com/', $ilegra['url']);

        $filter = new VacancyLocationFilter();

        $this->assertTrue($filter->isEligibleForCollection(
            'Indaiatuba, SP, Brasil',
            'Pessoa Engenheira de Software Júnior',
            'Atuação em modelo híbrido, com presença em Indaiatuba, São Paulo.',
            'Híbrido'
        ));
    }

    public function test_labcodes_official_career_page_is_registered(): void
    {
        $labcodes = config('vacancy_sources.own_career_pages.companies.labcodes');

        $this->assertSame('Labcodes', $labcodes['name']);
        $this->assertSame('https://labcodes.com.br/careers', $labcodes['url']);
    }

    public function test_globant_brazil_career_page_is_registered(): void
    {
        $globant = config('vacancy_sources.own_career_pages.companies.globant');

        $this->assertSame('Globant', $globant['name']);
        $this->assertSame('https://career.globant.com/?country=BR', $globant['url']);
    }

    public function test_mouts_ti_career_page_is_registered(): void
    {
        $mouts = config('vacancy_sources.own_career_pages.companies.mouts-ti');

        $this->assertSame('Mouts TI', $mouts['name']);
        $this->assertSame('https://mouts.info/', $mouts['url']);
    }

    public function test_senior_portal_keeps_one_source_and_separates_explicit_cigam_vacancies(): void
    {
        Http::fake([
            'https://vemprasenior.portaldetalentos.senior.com.br/' => Http::response(<<<'HTML'
                <html><head>
                    <script type="application/ld+json">
                    {
                        "@context": "https://schema.org",
                        "@graph": [
                            {
                                "@type": "JobPosting",
                                "title": "Desenvolvedor PHP Júnior (CIGAM)",
                                "description": "Atuação no desenvolvimento e manutenção de sistemas com PHP, Laravel, APIs REST e banco de dados. Participação em testes, correções e evolução contínua das aplicações.",
                                "datePosted": "2026-12-01T10:00:00Z",
                                "identifier": {"value": "cigam-123"},
                                "jobLocation": {"address": {"addressLocality": "Rio de Janeiro", "addressRegion": "RJ", "addressCountry": "BR"}}
                            },
                            {
                                "@type": "JobPosting",
                                "title": "Desenvolvedor Java Júnior",
                                "description": "Atuação no desenvolvimento de aplicações Java, APIs REST e microsserviços. Participação em testes automatizados, revisão de código e manutenção de sistemas corporativos.",
                                "datePosted": "2026-12-02T10:00:00Z",
                                "identifier": {"value": "senior-456"},
                                "jobLocation": {"address": {"addressLocality": "Rio de Janeiro", "addressRegion": "RJ", "addressCountry": "BR"}}
                            }
                        ]
                    }
                    </script>
                </head><body></body></html>
                HTML, 200
            ),
        ]);

        $source = new OwnCareerPageSource(
            companyKey: 'senior-sistemas',
            companyName: 'Senior Sistemas',
            url: 'https://vemprasenior.portaldetalentos.senior.com.br/',
        );

        $vacancies = collect($source->fetch())->keyBy('title');

        $this->assertSame('career-page:senior-sistemas', $source->name());
        $this->assertSame('CIGAM', $vacancies['Desenvolvedor PHP Júnior (CIGAM)']['company']);
        $this->assertSame('Senior Sistemas', $vacancies['Desenvolvedor Java Júnior']['company']);
    }

    public function test_sap_official_brazil_career_page_is_registered(): void
    {
        $sap = config('vacancy_sources.own_career_pages.companies.sap');

        $this->assertSame('SAP', $sap['name']);
        $this->assertSame('https://careers.sap.com/go/Brazil/8806901/', $sap['url']);
    }

    public function test_new_way_official_career_page_is_registered(): void
    {
        $newWay = config('vacancy_sources.own_career_pages.companies.new-way');

        $this->assertSame('New Way', $newWay['name']);
        $this->assertSame('https://gonewway.ai/trabalhe-conosco/', $newWay['url']);
    }

    public function test_senior_sistemas_is_registered_as_own_career_page(): void
    {
        $senior = config('vacancy_sources.own_career_pages.companies.senior-sistemas');

        $this->assertSame('Senior Sistemas', $senior['name']);
        $this->assertSame(
            'https://vemprasenior.portaldetalentos.senior.com.br/',
            $senior['url']
        );
    }

    public function test_uds_tecnologia_official_career_portal_is_registered(): void
    {
        $uds = config('vacancy_sources.own_career_pages.companies.uds-tecnologia');

        $this->assertSame('UDS Tecnologia', $uds['name']);
        $this->assertSame('https://vagas.uds.com.br/', $uds['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:uds-tecnologia', $factory->all());
    }

    public function test_citel_software_official_career_portal_is_registered(): void
    {
        $citel = config('vacancy_sources.own_career_pages.companies.citel-software');

        $this->assertSame('Citel Software', $citel['name']);
        $this->assertSame('https://www.citelsoftware.com.br/carreiras', $citel['url']);
    }

    public function test_gredom_sistemas_official_vacancy_page_is_registered(): void
    {
        $gredom = config('vacancy_sources.own_career_pages.companies.gredom-sistemas');

        $this->assertSame('Gredom Sistemas', $gredom['name']);
        $this->assertSame('https://www.gredom.com.br/vagas', $gredom['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:gredom-sistemas', $factory->all());
    }

    public function test_siscobra_official_career_page_is_registered(): void
    {
        $siscobra = config('vacancy_sources.own_career_pages.companies.siscobra');

        $this->assertSame('Siscobra', $siscobra['name']);
        $this->assertSame('https://siscobra.com.br/vagas', $siscobra['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:siscobra', $factory->all());
    }

    public function test_itcode_tech_systems_official_career_page_is_registered(): void
    {
        $itcode = config('vacancy_sources.own_career_pages.companies.itcode-tech-systems');

        $this->assertSame('ITCODE Tech Systems', $itcode['name']);
        $this->assertSame('https://www.itcodetech.com.br/trabalhe-conosco', $itcode['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:itcode-tech-systems', $factory->all());
    }

    public function test_ciss_is_registered_in_lg_portal_do_candidato_ats(): void
    {
        $ciss = config('vacancy_sources.lg_portal_candidato.companies.ciss');

        $this->assertSame('CISS S.A.', $ciss['name']);
        $this->assertSame(
            'https://prd-pc1.lg.com.br/Vagas/c/6C6ABB4D-4AA7-448F-9F0A-0CB9E95E0345/p/portaldocandidato/pt-BR/Busca/Index',
            $ciss['url']
        );

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('lg-portal-candidato:ciss', $factory->all());
    }

    public function test_corbee_official_career_page_is_registered(): void
    {
        $corbee = config('vacancy_sources.own_career_pages.companies.corbee');

        $this->assertSame('Corbee', $corbee['name']);
        $this->assertSame('https://corbee.com.br/trabalhe-conosco-2/', $corbee['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:corbee', $factory->all());
    }

    public function test_dotkon_official_career_page_is_registered(): void
    {
        $dotkon = config('vacancy_sources.own_career_pages.companies.dotkon');

        $this->assertSame('Dotkon', $dotkon['name']);
        $this->assertSame('https://carreiras.dotkon.co/vagas/', $dotkon['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:dotkon', $factory->all());
    }

    public function test_cloudwalk_official_career_page_is_registered(): void
    {
        $cloudwalk = config('vacancy_sources.own_career_pages.companies.cloudwalk');

        $this->assertSame('CloudWalk', $cloudwalk['name']);
        $this->assertSame('https://lp.cloudwalk.io/jobs', $cloudwalk['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:cloudwalk', $factory->all());
    }

    public function test_ginga_labs_official_career_page_is_registered(): void
    {
        $ginga = config('vacancy_sources.own_career_pages.companies.ginga-labs');

        $this->assertSame('Ginga Labs', $ginga['name']);
        $this->assertSame(
            'https://www.gingalabs.com.br/trabalhe-conosco',
            $ginga['url']
        );

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:ginga-labs', $factory->all());
    }

    public function test_rem_soft_sistemas_official_career_page_is_registered(): void
    {
        $remSoft = config('vacancy_sources.own_career_pages.companies.rem-soft-sistemas');

        $this->assertSame('Rem Soft Sistemas', $remSoft['name']);
        $this->assertSame('https://remsoft.com.br/trabalhe-conosco/', $remSoft['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:rem-soft-sistemas', $factory->all());
    }

    public function test_pepsico_official_brazil_career_portal_is_registered(): void
    {
        $pepsico = config('vacancy_sources.own_career_pages.companies.pepsico');

        $this->assertSame('PepsiCo', $pepsico['name']);
        $this->assertSame('https://www.pepsicojobs.com/brazil/jobs', $pepsico['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:pepsico', $factory->all());
    }

    public function test_incicle_public_recrutei_portal_is_registered(): void
    {
        $incicle = config('vacancy_sources.own_career_pages.companies.incicle');

        $this->assertSame('InCicle', $incicle['name']);
        $this->assertSame('https://jobs.recrutei.com.br/incicle', $incicle['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:incicle', $factory->all());
    }

    public function test_dqr_tech_public_recrutei_portal_is_registered_in_both_configurations(): void
    {
        $dqrTech = config('vacancy_sources.own_career_pages.companies.dqr-tech');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';

        $this->assertSame('DQR Tech', $dqrTech['name']);
        $this->assertSame('https://jobs.recrutei.com.br/dqr-tech', $dqrTech['url']);
        $this->assertSame($dqrTech, $fragment['own_career_pages']['companies']['dqr-tech']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:dqr-tech', $factory->all());
    }

    public function test_dbc_company_official_career_portal_is_registered(): void
    {
        $dbc = config('vacancy_sources.own_career_pages.companies.dbc-company');

        $this->assertSame('DBC Company', $dbc['name']);
        $this->assertSame('https://vagas.dbccompany.com.br/', $dbc['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:dbc-company', $factory->all());
    }

    public function test_teros_and_kcms_official_career_pages_are_registered(): void
    {
        $teros = config('vacancy_sources.own_career_pages.companies.teros');
        $kcms = config('vacancy_sources.own_career_pages.companies.kcms');

        $this->assertSame('Teros', $teros['name']);
        $this->assertSame('https://teros.com.br/empresa/trabalhe-conosco', $teros['url']);
        $this->assertSame('KCMS', $kcms['name']);
        $this->assertSame('https://www.kcms.com.br/trabalhe-conosco/', $kcms['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:teros', $factory->all());
        $this->assertArrayHasKey('career-page:kcms', $factory->all());

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';

        $this->assertSame($teros, $fragment['own_career_pages']['companies']['teros']);
        $this->assertSame($kcms, $fragment['own_career_pages']['companies']['kcms']);
    }

    public function test_reavo_and_algorix_official_career_pages_are_registered(): void
    {
        $reavo = config('vacancy_sources.own_career_pages.companies.reavo');
        $algorix = config('vacancy_sources.own_career_pages.companies.algorix');

        $this->assertSame('Reavo', $reavo['name']);
        $this->assertSame('https://www.reavo.com.br/vagas/', $reavo['url']);
        $this->assertSame('Algorix', $algorix['name']);
        $this->assertSame('https://algorix.com/carreiras', $algorix['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:reavo', $factory->all());
        $this->assertArrayHasKey('career-page:algorix', $factory->all());

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';
        $this->assertSame($reavo, $fragment['own_career_pages']['companies']['reavo']);
        $this->assertSame($algorix, $fragment['own_career_pages']['companies']['algorix']);
    }
    public function test_accerte_official_career_portal_is_registered(): void
    {
        $company = config('vacancy_sources.own_career_pages.companies.accerte');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';

        $this->assertSame('Accerte', $company['name']);
        $this->assertSame('https://carreiras.accerte.com.br/', $company['url']);
        $this->assertSame($company, $fragment['own_career_pages']['companies']['accerte']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:accerte', $factory->all());
    }

    public function test_cayena_official_vacancies_page_is_registered_as_own_career_page(): void
    {
        $cayena = config('vacancy_sources.own_career_pages.companies.cayena');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';

        $this->assertSame('Cayena', $cayena['name']);
        $this->assertSame('https://cayena.com/vagas/', $cayena['url']);
        $this->assertSame($cayena, $fragment['own_career_pages']['companies']['cayena']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:cayena', $factory->all());
    }


    public function test_impulso_official_opportunities_page_is_registered(): void
    {
        $company = config('vacancy_sources.own_career_pages.companies.impulso');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';

        $this->assertSame('Impulso', $company['name']);
        $this->assertSame(
            'https://impulso.team/para-profissionais/oportunidades/',
            $company['url']
        );
        $this->assertSame($company, $fragment['own_career_pages']['companies']['impulso']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('career-page:impulso', $factory->all());
    }


    public function test_dotkom_and_iclouds_official_career_pages_are_registered(): void
    {
        $dotkom = config('vacancy_sources.own_career_pages.companies.dotkom');
        $iclouds = config('vacancy_sources.own_career_pages.companies.iclouds-sistemas-web');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';

        $this->assertSame('Dotkom', $dotkom['name']);
        $this->assertSame('https://www.dotkom.com.br/trabalhe-conosco/', $dotkom['url']);
        $this->assertSame('iClouds Sistemas Web', $iclouds['name']);
        $this->assertSame('https://www.iclouds.com.br/quem-somos', $iclouds['url']);
        $this->assertSame($dotkom, $fragment['own_career_pages']['companies']['dotkom']);
        $this->assertSame($iclouds, $fragment['own_career_pages']['companies']['iclouds-sistemas-web']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $sources = $factory->all();

        $this->assertArrayHasKey('career-page:dotkom', $sources);
        $this->assertArrayHasKey('career-page:iclouds-sistemas-web', $sources);
    }

    public function test_sgbr_and_bueno_maestri_official_career_pages_are_registered(): void
    {
        $sgbr = config('vacancy_sources.own_career_pages.companies.sgbr');
        $buenoMaestri = config('vacancy_sources.own_career_pages.companies.bueno-maestri');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';

        $this->assertSame('SGBr Sistemas', $sgbr['name']);
        $this->assertSame('https://trabalhe-conosco.sgbr.com.br/', $sgbr['url']);
        $this->assertSame($sgbr, $fragment['own_career_pages']['companies']['sgbr']);

        $this->assertSame('Bueno & Maestri', $buenoMaestri['name']);
        $this->assertSame('https://buenomaestri.com/carreiras', $buenoMaestri['url']);
        $this->assertSame($buenoMaestri, $fragment['own_career_pages']['companies']['bueno-maestri']);

        $factory = app(VacancySourceFactory::class);
        $sources = $factory->all();

        $this->assertArrayHasKey('career-page:sgbr', $sources);
        $this->assertArrayHasKey('career-page:bueno-maestri', $sources);
    }

    public function test_soluti_digital_official_career_page_is_registered(): void
    {
        $soluti = config('vacancy_sources.own_career_pages.companies.soluti-digital');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';

        $this->assertSame('Soluti Digital', $soluti['name']);
        $this->assertSame('https://euquerosersoluti.com.br/', $soluti['url']);
        $this->assertSame($soluti, $fragment['own_career_pages']['companies']['soluti-digital']);

        $sources = app(VacancySourceFactory::class)->all();
        $this->assertArrayHasKey('career-page:soluti-digital', $sources);
        $this->assertInstanceOf(OwnCareerPageSource::class, $sources['career-page:soluti-digital']);
    }


    public function test_foursys_official_career_page_is_registered(): void
    {
        $foursys = config('vacancy_sources.own_career_pages.companies.foursys');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';

        $this->assertSame('Foursys', $foursys['name']);
        $this->assertSame('https://foursys.com.br/carreiras', $foursys['url']);
        $this->assertSame($foursys, $fragment['own_career_pages']['companies']['foursys']);

        $sources = app(VacancySourceFactory::class)->all();
        $this->assertArrayHasKey('career-page:foursys', $sources);
        $this->assertInstanceOf(OwnCareerPageSource::class, $sources['career-page:foursys']);
    }

    public function test_bomtrato_and_lello_public_recrutei_pages_are_registered(): void
    {
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/own_career_pages.php';
        $bomtrato = config('vacancy_sources.own_career_pages.companies.bomtrato');
        $lello = config('vacancy_sources.own_career_pages.companies.lello');

        $this->assertSame('Bomtrato', $bomtrato['name']);
        $this->assertSame('https://jobs.recrutei.com.br/bomtrato/vacancies', $bomtrato['url']);
        $this->assertSame($bomtrato, $fragment['own_career_pages']['companies']['bomtrato']);

        $this->assertSame('Lello', $lello['name']);
        $this->assertSame('https://jobs.recrutei.com.br/lello', $lello['url']);
        $this->assertSame($lello, $fragment['own_career_pages']['companies']['lello']);

        $sources = app(VacancySourceFactory::class)->all();
        $this->assertArrayHasKey('career-page:bomtrato', $sources);
        $this->assertArrayHasKey('career-page:lello', $sources);
    }
}
