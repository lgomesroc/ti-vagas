<?php

namespace Tests\Feature;

use App\Sources\GupyGlobalSource;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GupyGlobalSourceTest extends TestCase
{
    public function test_it_registers_db_formerly_dbserver_in_general_and_targeted_gupy_sources(): void
    {
        $general = $this->gupyCompanies()['db'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.db');

        $this->assertSame('DB', $general['name']);
        $this->assertSame('https://db.gupy.io/', $general['url']);
        $this->assertTrue($general['technology_only']);

        $this->assertSame('DB', $targeted['name']);
        $this->assertSame('https://db.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_grupo_olx_and_vector_unitech_in_general_and_targeted_gupy_sources(): void
    {
        $companies = $this->gupyCompanies();

        $expected = [
            'grupo-olx' => [
                'name' => 'Grupo OLX',
                'url' => 'https://vemsergrupoolx.gupy.io/',
            ],
            'vector-unitech' => [
                'name' => 'Vector Business Services',
                'url' => 'https://vector-unitech.gupy.io/',
            ],
        ];

        foreach ($expected as $key => $company) {
            $general = $companies[$key];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$key}");

            $this->assertSame($company['name'], $general['name']);
            $this->assertSame($company['url'], $general['url']);
            $this->assertTrue($general['technology_only']);

            $this->assertSame($company['name'], $targeted['name']);
            $this->assertSame($company['url'], $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);
        }
    }

    public function test_it_registers_econet_in_general_and_targeted_gupy_sources(): void
    {
        $general = $this->gupyCompanies()['econet'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.econet');

        $this->assertSame('Econet Editora Empresarial', $general['name']);
        $this->assertSame('https://econet.gupy.io/', $general['url']);
        $this->assertTrue($general['technology_only']);

        $this->assertSame('Econet Editora Empresarial', $targeted['name']);
        $this->assertSame('https://econet.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_tim_brasil_gupy_board_for_targeted_collection(): void
    {
        $company = config('vacancy_sources.gupy.targeted_companies.tim-brasil');

        $this->assertSame('TIM Brasil', $company['name']);
        $this->assertSame('https://vemprotime.gupy.io/', $company['url']);
        $this->assertTrue($company['technology_only']);
        $this->assertTrue($company['enabled']);
    }

    public function test_it_registers_banco_safra_in_general_and_targeted_gupy_sources(): void
    {
        $general = $this->gupyCompanies()['venhasersafra'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.venhasersafra');

        $this->assertSame('Banco Safra', $general['name']);
        $this->assertSame('https://venhasersafra.gupy.io/', $general['url']);
        $this->assertTrue($general['technology_only']);

        $this->assertSame('Banco Safra', $targeted['name']);
        $this->assertSame('https://venhasersafra.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-21 12:00:00');
        Cache::forget(GupyGlobalSource::LAST_SUCCESSFUL_AT_KEY);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_it_registers_saipos_in_legacy_and_targeted_gupy_sources(): void
    {
        $legacy = $this->gupyCompanies()['saipos'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.saipos');

        $this->assertSame('Saipos', $legacy['name']);
        $this->assertSame('https://saipos.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('Saipos', $targeted['name']);
        $this->assertSame('https://saipos.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_melhor_envio_in_legacy_and_targeted_gupy_sources(): void
    {
        $legacy = $this->gupyCompanies()['melhorenvio'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.melhorenvio');

        $this->assertSame('Melhor Envio', $legacy['name']);
        $this->assertSame('https://melhorenvio.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('Melhor Envio', $targeted['name']);
        $this->assertSame('https://melhorenvio.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_omie_gupy_board_for_targeted_collection(): void
    {
        $company = config('vacancy_sources.gupy.targeted_companies.omie');

        $this->assertSame('Omie', $company['name']);
        $this->assertSame('https://carreirasomie.gupy.io/', $company['url']);
        $this->assertTrue($company['technology_only']);
        $this->assertTrue($company['enabled']);
    }

    public function test_it_registers_vexpenses_gupy_board_for_targeted_collection(): void
    {
        $company = config('vacancy_sources.gupy.targeted_companies.vexpenses');

        $this->assertSame('VExpenses', $company['name']);
        $this->assertSame('https://vexpenses.gupy.io/', $company['url']);
        $this->assertTrue($company['technology_only']);
        $this->assertTrue($company['enabled']);
    }

    public function test_it_registers_vindi_gupy_board_for_targeted_collection(): void
    {
        $company = config('vacancy_sources.gupy.targeted_companies.vindi');

        $this->assertSame('Vindi', $company['name']);
        $this->assertSame('https://vindi.gupy.io/', $company['url']);
        $this->assertTrue($company['technology_only']);
        $this->assertTrue($company['enabled']);
    }

    public function test_it_registers_pixeon_gupy_board_for_targeted_collection(): void
    {
        $company = config('vacancy_sources.gupy.targeted_companies.pixeon');

        $this->assertSame('Pixeon', $company['name']);
        $this->assertSame('https://vemprapixeon.gupy.io/', $company['url']);
        $this->assertTrue($company['technology_only']);
        $this->assertTrue($company['enabled']);
    }

    public function test_it_registers_nuclea_gupy_board_for_targeted_collection(): void
    {
        $company = config('vacancy_sources.gupy.targeted_companies.nuclea');

        $this->assertSame('Núclea', $company['name']);
        $this->assertSame('https://nuclea.gupy.io/', $company['url']);
        $this->assertTrue($company['technology_only']);
        $this->assertTrue($company['enabled']);
    }

    public function test_it_registers_benner_gupy_board_for_targeted_collection(): void
    {
        $company = config('vacancy_sources.gupy.targeted_companies.benner');

        $this->assertSame('Benner', $company['name']);
        $this->assertSame('https://vemserbenner.gupy.io/', $company['url']);
        $this->assertTrue($company['technology_only']);
        $this->assertTrue($company['enabled']);
    }

    public function test_it_registers_yaman_gupy_board_for_targeted_collection(): void
    {
        $company = config('vacancy_sources.gupy.targeted_companies.yaman');

        $this->assertSame('Yaman', $company['name']);
        $this->assertSame('https://vemprayaman.gupy.io/', $company['url']);
        $this->assertTrue($company['technology_only']);
        $this->assertTrue($company['enabled']);
    }

    public function test_it_registers_gran_gupy_board_for_targeted_collection(): void
    {
        $legacy = $this->gupyCompanies()['gran'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.gran');

        $this->assertSame('GRAN', $legacy['name']);
        $this->assertSame('https://vemsergran.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('GRAN', $targeted['name']);
        $this->assertSame('https://vemsergran.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_capemisa_gupy_board_for_targeted_collection(): void
    {
        $legacy = $this->gupyCompanies()['capemisa'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.capemisa');

        $this->assertSame('CAPEMISA', $legacy['name']);
        $this->assertSame('https://capemisa.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('CAPEMISA', $targeted['name']);
        $this->assertSame('https://capemisa.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_record_tv_gupy_board_for_targeted_collection(): void
    {
        $legacy = $this->gupyCompanies()['recordtv'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.recordtv');

        $this->assertSame('Record TV (Grupo Record)', $legacy['name']);
        $this->assertSame('https://recordtv.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('Record TV (Grupo Record)', $targeted['name']);
        $this->assertSame('https://recordtv.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_spread_tecnologia_gupy_board_for_targeted_collection(): void
    {
        $legacy = $this->gupyCompanies()['spread'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.spread');

        $this->assertSame('Spread Tecnologia', $legacy['name']);
        $this->assertSame('https://spread.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('Spread Tecnologia', $targeted['name']);
        $this->assertSame('https://spread.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_maps_public_api_results_without_requesting_each_job_page(): void
    {
        Http::fake([
            'portal.gupy.io/api/job-search/jobs*' => Http::response(['data' => [[
                'id' => 987654,
                'name' => 'Desenvolvedor PHP Júnior',
                'careerPageName' => 'Empresa Teste',
                'careerPageSlug' => 'empresa-teste',
                'description' => '<p>Atuação com PHP e Laravel.</p>',
                'publishedDate' => '2026-11-20T10:00:00Z',
                'jobUrl' => 'https://empresa-teste.gupy.io/jobs/987654?jobBoardSource=gupy_public_page',
                'workplaceType' => 'remote',
                'type' => 'vacancy_type_effective',
                'city' => 'Rio de Janeiro',
                'state' => 'RJ',
            ]]]),
        ]);

        $source = new GupyGlobalSource(terms: ['desenvolvedor'], pageSize: 50, maxPages: 5);
        $jobs = $source->fetch();

        $this->assertCount(1, $jobs);
        $job = $jobs[0];
        $this->assertSame('987654', $job['external_id']);
        $this->assertSame('Empresa Teste', $job['company']);
        $this->assertSame('Desenvolvedor PHP Júnior', $job['title']);
        $this->assertSame('https://empresa-teste.gupy.io/jobs/987654', $job['application_url']);
        $this->assertSame('2026-11-20T10:00:00+00:00', $job['original_published_at']);
        $this->assertSame('Remoto', $job['work_model']);
        $this->assertSame('CLT', $job['employment_type']);

        Http::assertSent(fn ($request) =>
            str_starts_with($request->url(), 'https://portal.gupy.io/api/job-search/jobs?')
            && $request['jobName'] === 'desenvolvedor'
            && (int) $request['limit'] === 50
            && (int) $request['offset'] === 0
            && $request['sortBy'] === 'publishedDate'
            && $request['sortOrder'] === 'desc'
        );
        Http::assertSentCount(1);
    }

    public function test_lookback_override_ignores_the_last_successful_collection(): void
    {
        Cache::put(
            GupyGlobalSource::LAST_SUCCESSFUL_AT_KEY,
            '2026-11-21T11:00:00+00:00',
            now()->addDays(90)
        );

        Http::fake([
            'portal.gupy.io/api/job-search/jobs*' => Http::response(['data' => [[
                'id' => 555001,
                'name' => 'Desenvolvedor PHP Júnior',
                'careerPageName' => 'Empresa Teste',
                'careerPageSlug' => 'empresa-teste',
                'description' => '<p>Atuação com PHP e Laravel.</p>',
                'publishedDate' => '2026-11-05T10:00:00Z',
                'jobUrl' => 'https://empresa-teste.gupy.io/jobs/555001',
                'workplaceType' => 'remote',
                'type' => 'vacancy_type_effective',
                'city' => 'Rio de Janeiro',
                'state' => 'RJ',
            ]]]),
        ]);

        $incremental = new GupyGlobalSource(terms: ['desenvolvedor'], pageSize: 50, maxPages: 5);
        $this->assertCount(0, $incremental->fetch());
        $this->assertSame(1, $incremental->diagnostics()['outside_lookback']);

        $deep = (new GupyGlobalSource(terms: ['desenvolvedor'], pageSize: 50, maxPages: 5))
            ->withLookbackDays(30);
        $jobs = $deep->fetch();

        $this->assertCount(1, $jobs);
        $this->assertSame('555001', $jobs[0]['external_id']);
        $this->assertSame(0, $deep->diagnostics()['outside_lookback']);
    }

    public function test_it_stops_when_results_are_older_than_the_last_successful_collection(): void
    {
        Cache::put(
            GupyGlobalSource::LAST_SUCCESSFUL_AT_KEY,
            '2026-11-21T11:00:00+00:00',
            now()->addDays(90)
        );
        Http::fake([
            'portal.gupy.io/api/job-search/jobs*' => Http::response(['data' => [[
                'id' => 123,
                'name' => 'Desenvolvedor PHP Júnior',
                'careerPageName' => 'Empresa Teste',
                'description' => 'Descrição da vaga.',
                'publishedDate' => '2026-11-21T09:00:00Z',
                'jobUrl' => 'https://empresa.gupy.io/jobs/123',
                'workplaceType' => 'on-site',
                'type' => 'vacancy_type_effective',
                'city' => 'Niterói',
                'state' => 'RJ',
            ]]]),
        ]);

        $source = new GupyGlobalSource(terms: ['desenvolvedor'], pageSize: 50, maxPages: 5);
        $this->assertSame([], $source->fetch());

        Http::assertSentCount(1);
        $this->assertSame(1, $source->diagnostics()['outside_lookback']);
    }

    public function test_it_registers_sbt_gupy_board_for_legacy_and_targeted_collection(): void
    {
        $legacy = $this->gupyCompanies()['sbt'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.sbt');

        $this->assertSame('SBT', $legacy['name']);
        $this->assertSame('https://sejasbt.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('SBT', $targeted['name']);
        $this->assertSame('https://sejasbt.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_invent_software_in_legacy_and_targeted_gupy_sources(): void
    {
        $legacy = $this->gupyCompanies()['inventsoftware'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.inventsoftware');

        $this->assertSame('Invent Software', $legacy['name']);
        $this->assertSame('https://inventsoftware.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('Invent Software', $targeted['name']);
        $this->assertSame('https://inventsoftware.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_softdesign_in_legacy_and_targeted_gupy_sources(): void
    {
        $legacy = $this->gupyCompanies()['softdesign'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.softdesign');

        $this->assertSame('SoftDesign', $legacy['name']);
        $this->assertSame('https://softdesign.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('SoftDesign', $targeted['name']);
        $this->assertSame('https://softdesign.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_instituto_eldorado_in_legacy_and_targeted_gupy_sources(): void
    {
        $legacy = $this->gupyCompanies()['instituto-eldorado'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.instituto-eldorado');

        $this->assertSame('Instituto de Pesquisas ELDORADO', $legacy['name']);
        $this->assertSame('https://institutoeldorado.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('Instituto de Pesquisas ELDORADO', $targeted['name']);
        $this->assertSame('https://institutoeldorado.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_digibee_in_legacy_and_targeted_gupy_sources(): void
    {
        $legacy = $this->gupyCompanies()['digibee'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.digibee');

        $this->assertSame('Digibee', $legacy['name']);
        $this->assertSame('https://digibee.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('Digibee', $targeted['name']);
        $this->assertSame('https://digibee.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_mercos_in_legacy_and_targeted_gupy_sources(): void
    {
        $legacy = $this->gupyCompanies()['mercos'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.mercos');

        $this->assertSame('Mercos', $legacy['name']);
        $this->assertSame('https://mercos.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('Mercos', $targeted['name']);
        $this->assertSame('https://mercos.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_claranet_software_gertec_gaudium_and_vtal_in_legacy_and_targeted_gupy_sources(): void
    {
        $companies = [
            'claranet' => ['Claranet', 'https://claranet.gupy.io/'],
            'software' => ['Software.com.br', 'https://software.gupy.io/'],
            'gertec' => ['Gertec Brasil', 'https://gertec.gupy.io/'],
            'gaudium' => ['Gaudium', 'https://gaudium.gupy.io/'],
            'vtal' => ['V.tal', 'https://vtal.gupy.io/'],
        ];

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);
        }
    }

    public function test_it_registers_mtp_aliare_agriness_fadami_and_ambev_tech_in_legacy_and_targeted_gupy_sources(): void
    {
        $companies = [
            'mtpbrasil' => ['MTP Métodos e Tecnologia', 'https://mtpbrasil.gupy.io/'],
            'aliare' => ['Aliare', 'https://aliare.gupy.io/'],
            'agriness' => ['Agriness', 'https://agriness.gupy.io/'],
            'fadami' => ['Fadami', 'https://fadami.gupy.io/'],
            'ambevtech' => ['Ambev Tech', 'https://ambevtech.gupy.io/'],
        ];

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);
        }
    }

    public function test_it_registers_aurum_in_legacy_and_targeted_gupy_sources_with_its_official_career_page(): void
    {
        $legacy = $this->gupyCompanies()['aurum'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.aurum');

        $this->assertSame('Aurum Software', $legacy['name']);
        $this->assertSame('https://aurum.gupy.io/', $legacy['url']);
        $this->assertSame('https://www.aurum.com.br/trabalhe-conosco/', $legacy['career_page_url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame($legacy, $targeted);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_crown_brasil_in_legacy_and_targeted_gupy_sources(): void
    {
        $legacy = $this->gupyCompanies()['crownbrasil'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.crownbrasil');

        $this->assertSame('Crown Brasil', $legacy['name']);
        $this->assertSame('https://crownbrasil.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('Crown Brasil', $targeted['name']);
        $this->assertSame('https://crownbrasil.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }

    public function test_it_registers_sidi_and_fueltech_in_legacy_and_targeted_gupy_sources(): void
    {
        $companies = [
            'sidi' => ['SiDi', 'https://sidi.gupy.io/'],
            'fueltech' => ['FuelTech', 'https://fueltech.gupy.io/'],
        ];

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);
        }
    }

    public function test_it_registers_bib_grupo_itg_pes_sem_dor_and_agenda_assessoria_in_gupy(): void
    {
        $companies = [
            'bib' => ['Banco Industrial do Brasil (BIB)', 'https://bib.gupy.io/'],
            'ncs' => ['Grupo ITG', 'https://ncs.gupy.io/'],
            'pessemdor' => ['Pés Sem Dor', 'https://pessemdor.gupy.io/'],
            'agendaassessoria' => ['Agenda Assessoria', 'https://agendaassessoria.gupy.io/'],
        ];

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");
            $modularLegacy = $this->modularGupyCompanies($fragment)[$slug];
            $modularTargeted = $fragment['gupy']['targeted_companies'][$slug];

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);

            $this->assertSame($legacy, $modularLegacy);
            $this->assertSame($targeted, $modularTargeted);
        }
    }

    public function test_it_registers_b4a_iplace_and_sofist_in_legacy_and_targeted_gupy_sources(): void
    {
        $companies = [
            'b4a' => ['B4A', 'https://b4a.gupy.io/'],
            'iplace' => ['iPlace', 'https://iplace.gupy.io/'],
            'vemprasofist' => ['Sofist', 'https://vemprasofist.gupy.io/'],
        ];

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");
            $modularLegacy = $this->modularGupyCompanies($fragment)[$slug];
            $modularTargeted = $fragment['gupy']['targeted_companies'][$slug];

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);

            $this->assertSame($legacy, $modularLegacy);
            $this->assertSame($targeted, $modularTargeted);
        }
    }

    public function test_it_registers_cpp_digital_arteris_prophix_technomar_gntech_and_just_solutions_in_legacy_and_targeted_gupy_sources(): void
    {
        $companies = [
            'cloudplusplus' => ['CPP Digital', 'https://cloudplusplus.gupy.io/'],
            'arteristecnologia' => ['Arteris Tecnologia e Inovação', 'https://arteristecnologia.gupy.io/'],
            'prophixlatam' => ['Prophix Latam', 'https://prophixlatam.gupy.io/'],
            'technomar' => ['Technomar Engenharia', 'https://technomar.gupy.io/'],
            'gntech' => ['GnTech Exames', 'https://gntech.gupy.io/'],
            'justsolutions' => ['Just Solutions', 'https://justsolutions.gupy.io/'],
        ];

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");
            $modularLegacy = $this->modularGupyCompanies($fragment)[$slug];
            $modularTargeted = $fragment['gupy']['targeted_companies'][$slug];

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);

            $this->assertSame($legacy, $modularLegacy);
            $this->assertSame($targeted, $modularTargeted);
        }
    }

    public function test_docket_is_registered_in_legacy_targeted_and_modular_gupy_configs(): void
    {
        $legacy = $this->gupyCompanies()['docket'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.docket');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        $this->assertSame('Docket', $legacy['name']);
        $this->assertSame('https://docket.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);
        $this->assertSame($legacy, $this->modularGupyCompanies($fragment)['docket']);

        $this->assertSame('Docket', $targeted['name']);
        $this->assertSame('https://docket.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
        $this->assertSame($targeted, $fragment['gupy']['targeted_companies']['docket']);
    }

    public function test_nelogica_is_registered_in_legacy_targeted_and_modular_gupy_configs(): void
    {
        $legacy = $this->gupyCompanies()['nelogica'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.nelogica');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        $this->assertSame('Nelogica', $legacy['name']);
        $this->assertSame('https://nelogica.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);
        $this->assertSame($legacy, $this->modularGupyCompanies($fragment)['nelogica']);

        $this->assertSame('Nelogica', $targeted['name']);
        $this->assertSame('https://nelogica.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
        $this->assertSame($targeted, $fragment['gupy']['targeted_companies']['nelogica']);
    }

    public function test_it_registers_akross_algar_bemobi_and_boavista_in_legacy_targeted_and_modular_gupy_configs(): void
    {
        $companies = [
            'akross' => ['Akross', 'https://akross.gupy.io/'],
            'algar' => ['Algar Tech', 'https://algar.gupy.io/'],
            'bemobi' => ['Bemobi', 'https://bemobi.gupy.io/'],
            'boavista' => ['Boa Vista Tecnologia', 'https://boavista.gupy.io/'],
        ];

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");
            $modularLegacy = $this->modularGupyCompanies($fragment)[$slug];
            $modularTargeted = $fragment['gupy']['targeted_companies'][$slug];

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);

            $this->assertSame($legacy, $modularLegacy);
            $this->assertSame($targeted, $modularTargeted);
        }
    }

    public function test_it_registers_cadastra_cesar_clearsale_clickbus_and_dock_in_legacy_targeted_and_modular_gupy_configs(): void
    {
        $companies = [
            'cadastra' => ['Cadastra', 'https://cadastra.gupy.io/'],
            'cesar' => ['CESAR', 'https://cesar.gupy.io/'],
            'clearsale' => ['ClearSale', 'https://clearsale.gupy.io/'],
            'clickbus' => ['ClickBus', 'https://clickbus.gupy.io/'],
            'dock' => ['Dock', 'https://dock.gupy.io/'],
        ];

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");
            $modularLegacy = $this->modularGupyCompanies($fragment)[$slug];
            $modularTargeted = $fragment['gupy']['targeted_companies'][$slug];

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);

            $this->assertSame($legacy, $modularLegacy);
            $this->assertSame($targeted, $modularTargeted);
        }
    }

    public function test_it_registers_confitec_convenia_corebiz_cortex_and_creditas_in_legacy_targeted_and_modular_gupy_configs(): void
    {
        $companies = [
            'confitec' => ['Confitec', 'https://confitec.gupy.io/'],
            'convenia' => ['Convenia', 'https://convenia.gupy.io/'],
            'corebiz' => ['Corebiz', 'https://corebiz.gupy.io/'],
            'cortex' => ['Cortex', 'https://cortex.gupy.io/'],
            'creditas' => ['Creditas', 'https://creditas.gupy.io/'],
        ];

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");
            $modularLegacy = $this->modularGupyCompanies($fragment)[$slug];
            $modularTargeted = $fragment['gupy']['targeted_companies'][$slug];

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);

            $this->assertSame($legacy, $modularLegacy);
            $this->assertSame($targeted, $modularTargeted);
        }
    }

    public function test_it_registers_digio_dotz_and_gamers_club_in_legacy_targeted_and_modular_gupy_configs(): void
    {
        $companies = [
            'digio' => ['Digio', 'https://digio.gupy.io/'],
            'dotz' => ['Dotz', 'https://dotz.gupy.io/'],
            'gamersclub' => ['Gamers Club', 'https://gamersclub.gupy.io/'],
        ];

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");
            $modularLegacy = $this->modularGupyCompanies($fragment)[$slug];
            $modularTargeted = $fragment['gupy']['targeted_companies'][$slug];

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);

            $this->assertSame($legacy, $modularLegacy);
            $this->assertSame($targeted, $modularTargeted);
        }
    }

    public function test_it_registers_genial_invillia_ish_leega_and_looqbox_in_legacy_targeted_and_modular_gupy_configs(): void
    {
        $companies = [
            'genial' => ['Genial Investimentos', 'https://genial.gupy.io/'],
            'invillia' => ['Invillia', 'https://invillia.gupy.io/'],
            'ishtecnologia' => ['ISH Tecnologia', 'https://ishtecnologia.gupy.io/'],
            'leega' => ['Leega', 'https://leega.gupy.io/'],
            'looqbox' => ['Looqbox', 'https://looqbox.gupy.io/'],
        ];

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");
            $modularLegacy = $this->modularGupyCompanies($fragment)[$slug];
            $modularTargeted = $fragment['gupy']['targeted_companies'][$slug];

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);

            $this->assertSame($legacy, $modularLegacy);
            $this->assertSame($targeted, $modularTargeted);
        }
    }

    public function test_it_registers_m4u_mandae_mobit_movida_and_mundiale_in_legacy_targeted_and_modular_gupy_configs(): void
    {
        $companies = [
            'm4u' => ['M4U', 'https://m4u.gupy.io/'],
            'mandae' => ['Mandaê', 'https://mandae.gupy.io/'],
            'mobit' => ['Mobit Tecnologia', 'https://mobit.gupy.io/'],
            'movida' => ['Movida', 'https://movida.gupy.io/'],
            'mundiale' => ['Mundiale', 'https://mundiale.gupy.io/'],
        ];

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");
            $modularLegacy = $this->modularGupyCompanies($fragment)[$slug];
            $modularTargeted = $fragment['gupy']['targeted_companies'][$slug];

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);

            $this->assertSame($legacy, $modularLegacy);
            $this->assertSame($targeted, $modularTargeted);
        }
    }

    public function test_it_registers_mundipagg_nexxera_nodis_orizon_and_padtec_in_legacy_targeted_and_modular_gupy_configs(): void
    {
        $companies = [
            'mundipagg' => ['Mundipagg', 'https://mundipagg.gupy.io/'],
            'nexxera' => ['Nexxera', 'https://nexxera.gupy.io/'],
            'nodis' => ['Nodis', 'https://nodis.gupy.io/'],
            'orizon' => ['Orizon Valorização de Resíduos', 'https://orizon.gupy.io/'],
            'padtec' => ['Padtec', 'https://padtec.gupy.io/'],
        ];

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");
            $modularLegacy = $this->modularGupyCompanies($fragment)[$slug];
            $modularTargeted = $fragment['gupy']['targeted_companies'][$slug];

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);

            $this->assertSame($legacy, $modularLegacy);
            $this->assertSame($targeted, $modularTargeted);
        }
    }

    public function test_it_registers_target_sistemas_tecban_telemont_truckpad_and_webjump_in_legacy_targeted_and_modular_gupy_configs(): void
    {
        $companies = [
            'targetsistemas' => ['Target Sistemas', 'https://targetsistemas.gupy.io/'],
            'tecban' => ['Tecban', 'https://tecban.gupy.io/'],
            'telemont' => ['Telemont', 'https://telemont.gupy.io/'],
            'truckpad' => ['TruckPad', 'https://truckpad.gupy.io/'],
            'webjump' => ['Webjump', 'https://webjump.gupy.io/'],
        ];

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");
            $modularLegacy = $this->modularGupyCompanies($fragment)[$slug];
            $modularTargeted = $fragment['gupy']['targeted_companies'][$slug];

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);

            $this->assertSame($legacy, $modularLegacy);
            $this->assertSame($targeted, $modularTargeted);
        }
    }

    public function test_it_registers_pagarme_phoebus_pitzi_positivo_and_sciensa_in_legacy_targeted_and_modular_gupy_configs(): void
    {
        $companies = [
            'pagarme' => ['Pagar.me', 'https://pagarme.gupy.io/'],
            'phoebus' => ['Phoebus', 'https://phoebus.gupy.io/'],
            'pitzi' => ['Pitzi', 'https://pitzi.gupy.io/'],
            'positivo' => ['Positivo', 'https://positivo.gupy.io/'],
            'sciensa' => ['Sciensa', 'https://sciensa.gupy.io/'],
        ];

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        foreach ($companies as $slug => [$name, $url]) {
            $legacy = $this->gupyCompanies()[$slug];
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");
            $modularLegacy = $this->modularGupyCompanies($fragment)[$slug];
            $modularTargeted = $fragment['gupy']['targeted_companies'][$slug];

            $this->assertSame($name, $legacy['name']);
            $this->assertSame($url, $legacy['url']);
            $this->assertTrue($legacy['technology_only']);

            $this->assertSame($name, $targeted['name']);
            $this->assertSame($url, $targeted['url']);
            $this->assertTrue($targeted['technology_only']);
            $this->assertTrue($targeted['enabled']);

            $this->assertSame($legacy, $modularLegacy);
            $this->assertSame($targeted, $modularTargeted);
        }
    }

    public function test_it_registers_banco_yamaha_in_general_and_targeted_gupy_sources(): void
    {
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        $expected = [
            'name' => 'Banco Yamaha Motor do Brasil',
            'url' => 'https://yamaha.gupy.io/',
            'technology_only' => true,
            'enabled' => true,
        ];

        $legacy = $this->gupyCompanies()['banco-yamaha'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.banco-yamaha');
        $modularLegacy = $this->modularGupyCompanies($fragment)['banco-yamaha'];
        $modularTargeted = $fragment['gupy']['targeted_companies']['banco-yamaha'];

        $this->assertSame($expected, $legacy);
        $this->assertSame($expected + ['enabled' => true], $targeted);
        $this->assertSame($legacy, $modularLegacy);
        $this->assertSame($targeted, $modularTargeted);
    }

    public function test_it_registers_zenvia_in_legacy_targeted_and_modular_gupy_configs(): void
    {
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        $expected = [
            'name' => 'Zenvia',
            'url' => 'https://zenvia.gupy.io/',
            'technology_only' => true,
            'enabled' => true,
        ];

        $legacy = $this->gupyCompanies()['zenvia'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.zenvia');
        $modularLegacy = $this->modularGupyCompanies($fragment)['zenvia'];
        $modularTargeted = $fragment['gupy']['targeted_companies']['zenvia'];

        $this->assertSame($expected, $legacy);
        $this->assertSame($expected + ['enabled' => true], $targeted);
        $this->assertSame($legacy, $modularLegacy);
        $this->assertSame($targeted, $modularTargeted);
    }
    public function test_it_registers_asap_log_in_general_and_targeted_gupy_sources(): void
    {
        $legacy = $this->gupyCompanies()['asaplog'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.asaplog');

        $this->assertSame('ASAP Log', $legacy['name']);
        $this->assertSame('https://asaplog.gupy.io/', $legacy['url']);
        $this->assertTrue($legacy['technology_only']);

        $this->assertSame('ASAP Log', $targeted['name']);
        $this->assertSame('https://asaplog.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }


    public function test_it_registers_mais_a_educacao_tech_in_general_and_targeted_gupy_sources(): void
    {
        $general = $this->gupyCompanies()['maisaedu-tech'];
        $targeted = config('vacancy_sources.gupy.targeted_companies.maisaedu-tech');

        $this->assertSame('+A Educação Tech', $general['name']);
        $this->assertSame('https://maisaedu-tech.gupy.io/', $general['url']);
        $this->assertTrue($general['technology_only']);

        $this->assertSame('+A Educação Tech', $targeted['name']);
        $this->assertSame('https://maisaedu-tech.gupy.io/', $targeted['url']);
        $this->assertTrue($targeted['technology_only']);
        $this->assertTrue($targeted['enabled']);
    }
    public function test_it_registers_ambar_energia_in_general_and_targeted_gupy_sources(): void
    {
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        $expected = [
            'name' => 'Âmbar Energia',
            'url' => 'https://ambarenergia.gupy.io/',
            'technology_only' => true,
        ];

        $general = config('vacancy_sources.gupy.companies.ambarenergia');
        $targeted = config('vacancy_sources.gupy.targeted_companies.ambarenergia');
        $modularGeneral = $fragment['gupy']['companies']['ambarenergia'];
        $modularTargeted = $fragment['gupy']['targeted_companies']['ambarenergia'];

        $this->assertSame($expected, $general);
        $this->assertSame($expected + ['enabled' => true], $targeted);
        $this->assertSame($general, $modularGeneral);
        $this->assertSame($targeted, $modularTargeted);
    }


    public function test_it_registers_sin_and_fortlev_in_general_and_targeted_gupy_sources(): void
    {
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        foreach ([
            'vemprasin' => [
                'name' => 'S.I.N. Sistema de Implante S.A.',
                'url' => 'https://vemprasin.gupy.io/',
                'technology_only' => true,
            ],
            'fortlev' => [
                'name' => 'FORTLEV',
                'url' => 'https://fortlev.gupy.io/',
                'technology_only' => true,
            ],
        ] as $slug => $expected) {
            $general = config("vacancy_sources.gupy.companies.{$slug}");
            $targeted = config("vacancy_sources.gupy.targeted_companies.{$slug}");

            $this->assertSame($expected, $general);
            $this->assertSame($expected + ['enabled' => true], $targeted);
            $this->assertSame($general, $fragment['gupy']['companies'][$slug]);
            $this->assertSame($targeted, $fragment['gupy']['targeted_companies'][$slug]);
        }
    }


    public function test_it_registers_grupo_bancorbras_in_general_and_targeted_gupy_sources(): void
    {
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';

        $expected = [
            'name' => 'Grupo Bancorbrás',
            'url' => 'https://bancorbras.gupy.io/',
            'technology_only' => true,
        ];

        $legacy = config('vacancy_sources.gupy.companies.bancorbras');
        $targeted = config('vacancy_sources.gupy.targeted_companies.bancorbras');
        $modularGeneral = $fragment['gupy']['companies']['bancorbras'];
        $modularTargeted = $fragment['gupy']['targeted_companies']['bancorbras'];

        $this->assertSame($expected, $legacy);
        $this->assertSame($expected + ['enabled' => true], $targeted);
        $this->assertSame($legacy, $modularGeneral);
        $this->assertSame($targeted, $modularTargeted);
    }

    /**
     * Retorna a lista efetiva de empresas Gupy: targeted_companies prevalece
     * sobre companies, conforme a composição usada pelos coletores.
     */
    private function gupyCompanies(): array
    {
        return array_replace(
            config('vacancy_sources.gupy.companies', []),
            config('vacancy_sources.gupy.targeted_companies', [])
        );
    }

    /** @param array<string, mixed> $fragment */
    private function modularGupyCompanies(array $fragment): array
    {
        return array_replace(
            $fragment['gupy']['companies'],
            $fragment['gupy']['targeted_companies']
        );
    }


    public function test_it_registers_isa_energia_brasil_in_general_and_targeted_gupy_sources(): void
    {
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';
        $legacyConfig = require dirname(__DIR__, 2) . '/legacy/vacancy_sources.legacy.php';

        $expected = [
            'name' => 'ISA ENERGIA BRASIL',
            'url' => 'https://isaenergiabrasil.gupy.io/',
            'technology_only' => true,
        ];

        $general = config('vacancy_sources.gupy.companies.isaenergiabrasil');
        $targeted = config('vacancy_sources.gupy.targeted_companies.isaenergiabrasil');

        $this->assertSame($expected, $general);
        $this->assertSame($expected + ['enabled' => true], $targeted);
        $this->assertSame($expected, $fragment['gupy']['companies']['isaenergiabrasil']);
        $this->assertSame($expected + ['enabled' => true], $fragment['gupy']['targeted_companies']['isaenergiabrasil']);
        $this->assertSame($expected, $legacyConfig['gupy']['companies']['isaenergiabrasil']);
        $this->assertSame($expected + ['enabled' => true], $legacyConfig['gupy']['targeted_companies']['isaenergiabrasil']);
    }


    public function test_it_registers_cruzeiro_do_sul_educacional_in_general_and_targeted_gupy_sources(): void
    {
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';
        $legacyConfig = require dirname(__DIR__, 2) . '/legacy/vacancy_sources.legacy.php';

        $expected = [
            'name' => 'Cruzeiro do Sul Educacional',
            'url' => 'https://cruzeirodosuleducacional.gupy.io/',
            'technology_only' => true,
        ];

        $general = config('vacancy_sources.gupy.companies.cruzeiro-sul-educacional');
        $targeted = config('vacancy_sources.gupy.targeted_companies.cruzeiro-sul-educacional');

        $this->assertSame($expected, $general);
        $this->assertSame($expected + ['enabled' => true], $targeted);
        $this->assertSame($expected, $fragment['gupy']['companies']['cruzeiro-sul-educacional']);
        $this->assertSame($expected + ['enabled' => true], $fragment['gupy']['targeted_companies']['cruzeiro-sul-educacional']);
        $this->assertSame($expected, $legacyConfig['gupy']['companies']['cruzeiro-sul-educacional']);
        $this->assertSame($expected + ['enabled' => true], $legacyConfig['gupy']['targeted_companies']['cruzeiro-sul-educacional']);
    }

    public function test_it_registers_vli_logistica_in_general_and_targeted_gupy_sources(): void
    {
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/gupy.php';
        $legacyConfig = require dirname(__DIR__, 2) . '/legacy/vacancy_sources.legacy.php';

        $expected = [
            'name' => 'VLI Logística',
            'url' => 'https://vli-vagas-externas.gupy.io/',
            'technology_only' => true,
        ];

        $general = config('vacancy_sources.gupy.companies.vli-vagas-externas');
        $targeted = config('vacancy_sources.gupy.targeted_companies.vli-vagas-externas');

        $this->assertSame($expected, $general);
        $this->assertSame($expected + ['enabled' => true], $targeted);
        $this->assertSame($expected, $fragment['gupy']['companies']['vli-vagas-externas']);
        $this->assertSame($expected + ['enabled' => true], $fragment['gupy']['targeted_companies']['vli-vagas-externas']);
        $this->assertSame($expected, $legacyConfig['gupy']['companies']['vli-vagas-externas']);
        $this->assertSame($expected + ['enabled' => true], $legacyConfig['gupy']['targeted_companies']['vli-vagas-externas']);
    }


}
