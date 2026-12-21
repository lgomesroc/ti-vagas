<?php

namespace Tests\Feature;

use App\Sources\GupySource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GupySourceTest extends TestCase
{
    public function test_athletico_paranaense_and_atletico_mineiro_are_registered_with_verified_gupy_boards(): void
    {
        $athletico = config('vacancy_sources.gupy.targeted_companies.athletico');
        $atleticoMineiro = config('vacancy_sources.gupy.targeted_companies.atletico-mineiro');

        $this->assertSame('Club Athletico Paranaense', $athletico['name']);
        $this->assertSame('https://athletico.gupy.io/', $athletico['url']);
        $this->assertSame('Clube Atlético Mineiro', $atleticoMineiro['name']);
        $this->assertSame('https://galo.gupy.io/', $atleticoMineiro['url']);
    }

    public function test_it_extracts_a_job_posting_from_next_data_and_json_ld(): void
    {
        $baseUrl = 'https://empresa-teste.gupy.io';
        $nextData = json_encode([
            'props' => ['pageProps' => ['jobs' => [['id' => 456]]]],
        ], JSON_THROW_ON_ERROR);
        $listing = '<html><body><script id="__NEXT_DATA__" type="application/json">'
            . $nextData
            . '</script><a href="/jobs/456">Vaga</a></body></html>';

        $jobPosting = [
            '@context' => 'https://schema.org',
            '@type' => 'JobPosting',
            'title' => 'Desenvolvedor C# Júnior',
            'description' => '<p>Desenvolvimento de sistemas.</p>',
            'datePosted' => '2026-11-10',
            'employmentType' => ['FULL_TIME'],
            'jobLocation' => [[
                'address' => [
                    'addressLocality' => 'Rio de Janeiro',
                    'addressRegion' => ['name' => 'Rio de Janeiro'],
                    'addressCountry' => ['name' => 'Brasil'],
                ],
            ]],
            'jobLocationType' => 'TELECOMMUTE',
        ];
        $detail = '<html><body><script type="application/ld+json">'
            . json_encode($jobPosting, JSON_THROW_ON_ERROR)
            . '</script></body></html>';

        Http::fake([
            $baseUrl . '/' => Http::response($listing),
            $baseUrl . '/jobs/456' => Http::response($detail),
        ]);

        $source = new GupySource(
            subdomain: 'empresa-teste',
            companyName: 'Empresa Teste',
            baseUrl: $baseUrl,
        );

        $vacancies = collect($source->fetch())->all();

        $this->assertCount(1, $vacancies);
        $this->assertSame('Desenvolvedor C# Júnior', $vacancies[0]['title']);
        $this->assertSame('Empresa Teste', $vacancies[0]['company']);
        $this->assertSame('456', $vacancies[0]['external_id']);
        $this->assertSame('Rio de Janeiro', $vacancies[0]['city']);
        $this->assertSame('Brasil', $vacancies[0]['country']);
        $this->assertSame('remote', $vacancies[0]['work_model']);
        $this->assertSame('full_time', $vacancies[0]['employment_type']);
    }


    public function test_it_excludes_non_technology_roles_when_technology_only_is_enabled(): void
    {
        $baseUrl = 'https://empresa-teste.gupy.io';
        $listing = '<script id="__NEXT_DATA__" type="application/json">'
            . json_encode(['props' => ['pageProps' => ['jobs' => [['id' => 987]]]]])
            . '</script><a href="/jobs/987">Vaga</a>';
        $posting = [
            '@type' => 'JobPosting',
            'title' => 'Analista de BI Júnior',
            'description' => 'Atuação com indicadores e relatórios.',
            'datePosted' => '2026-11-10',
        ];
        $detail = '<script type="application/ld+json">'
            . json_encode($posting)
            . '</script>';

        Http::fake([
            $baseUrl . '/' => Http::response($listing),
            $baseUrl . '/jobs/987' => Http::response($detail),
        ]);

        $source = new GupySource(
            subdomain: 'empresa-teste',
            companyName: 'Empresa Teste',
            baseUrl: $baseUrl,
            technologyOnly: true,
        );

        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_it_discards_talent_pool_announcements(): void
    {
        $baseUrl = 'https://empresa-teste.gupy.io';
        $listing = '<script id="__NEXT_DATA__" type="application/json">'
            . json_encode(['props' => ['pageProps' => ['jobs' => [['id' => 789]]]]])
            . '</script><a href="/jobs/789">Vaga</a>';
        $posting = [
            '@type' => 'JobPosting',
            'title' => 'Banco de Talentos de Tecnologia',
            'description' => 'Cadastre seu currículo.',
        ];
        $detail = '<script type="application/ld+json">'
            . json_encode($posting)
            . '</script>';

        Http::fake([
            $baseUrl . '/' => Http::response($listing),
            $baseUrl . '/jobs/789' => Http::response($detail),
        ]);

        $source = new GupySource('empresa-teste', 'Empresa Teste', baseUrl: $baseUrl);

        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_montreal_is_registered_as_a_targeted_gupy_board(): void
    {
        $montreal = config('vacancy_sources.gupy.targeted_companies.montreal');

        $this->assertSame('Montreal', $montreal['name']);
        $this->assertSame('https://montreal.gupy.io/', $montreal['url']);
        $this->assertArrayNotHasKey('technology_only', $montreal);
    }

    public function test_skill_consultoria_is_registered_without_technology_only_restriction(): void
    {
        $skill = config('vacancy_sources.gupy.companies.skill-consultoria');

        $this->assertSame('Skill Consultoria', $skill['name']);
        $this->assertSame('https://skillconsultoria.gupy.io/', $skill['url']);
        $this->assertArrayNotHasKey('technology_only', $skill);
    }

    public function test_drogaria_globo_is_registered_separately_from_globo(): void
    {
        $drogariaGlobo = config('vacancy_sources.gupy.companies.drogaria-globo');
        $globo = config('vacancy_sources.gupy.companies.globo');

        $this->assertSame('Drogaria Globo', $drogariaGlobo['name']);
        $this->assertSame('https://drogariaglobo.gupy.io/', $drogariaGlobo['url']);
        $this->assertTrue($drogariaGlobo['technology_only']);

        $this->assertSame('Globo', $globo['name']);
        $this->assertSame('https://globo.gupy.io/', $globo['url']);
    }

    public function test_mrvco_and_keeggo_tech_are_registered_as_technology_only_gupy_sources(): void
    {
        $mrvco = config('vacancy_sources.gupy.companies.mrvco');
        $keeggoTech = config('vacancy_sources.gupy.companies.keeggotech');

        $this->assertSame('MRV&CO', $mrvco['name']);
        $this->assertSame('https://vagas-mrveco.gupy.io/', $mrvco['url']);
        $this->assertTrue($mrvco['technology_only']);

        $this->assertSame('Keeggo Tech', $keeggoTech['name']);
        $this->assertSame('https://keeggotech.gupy.io/', $keeggoTech['url']);
        $this->assertTrue($keeggoTech['technology_only']);
    }

    public function test_light_is_registered_as_a_technology_only_gupy_source(): void
    {
        $light = config('vacancy_sources.gupy.companies.talentoslight');

        $this->assertSame('Light', $light['name']);
        $this->assertSame('https://talentoslight.gupy.io/', $light['url']);
        $this->assertTrue($light['technology_only']);
    }
    public function test_fast_shop_and_hdi_seguros_are_registered_as_technology_only_gupy_sources(): void
    {
        $companies = [
            'fastshop' => ['Fast Shop', 'https://fastshop.gupy.io/'],
            'hdiseguros' => ['HDI Seguros', 'https://hdiseguros.gupy.io/'],
        ];

        $configuredCompanies = array_replace(
            config('vacancy_sources.gupy.companies', []),
            config('vacancy_sources.gupy.targeted_companies', [])
        );

        foreach ($companies as $key => [$name, $url]) {
            $company = $configuredCompanies[$key] ?? null;

            $this->assertSame($name, $company['name']);
            $this->assertSame($url, $company['url']);
            $this->assertTrue($company['technology_only']);
            $this->assertTrue($company['enabled']);
        }
    }

    public function test_tokio_marine_is_registered_as_an_enabled_technology_gupy_source(): void
    {
        $configuredCompanies = array_replace(
            config('vacancy_sources.gupy.companies', []),
            config('vacancy_sources.gupy.targeted_companies', [])
        );
        $tokioMarine = $configuredCompanies['tokiomarine'] ?? null;
        $targetedTokioMarine = config('vacancy_sources.gupy.targeted_companies.tokiomarine');

        $this->assertSame('Tokio Marine', $tokioMarine['name']);
        $this->assertSame('https://tokiomarine.gupy.io/', $tokioMarine['url']);
        $this->assertTrue($tokioMarine['technology_only']);
        $this->assertTrue($tokioMarine['enabled']);
        $this->assertSame($tokioMarine, $targetedTokioMarine);
    }


    public function test_tbforte_is_registered_with_its_verified_gupy_board(): void
    {
        $company = config('vacancy_sources.gupy.companies.tbforte');

        $this->assertSame('TBForte', $company['name']);
        $this->assertSame('https://tbforte.gupy.io/', $company['url']);
        $this->assertTrue($company['technology_only']);
    }


    public function test_vision_cybersecurity_is_registered_as_a_technology_only_gupy_source(): void
    {
        $company = config('vacancy_sources.gupy.companies.vision-cybersecurity');

        $this->assertSame('Vision Cybersecurity', $company['name']);
        $this->assertSame('https://visioncybersecurity.gupy.io/', $company['url']);
        $this->assertTrue($company['technology_only']);
    }


    public function test_omni_tech_is_registered_as_a_technology_only_gupy_source(): void
    {
        $company = config('vacancy_sources.gupy.companies.omnitech');

        $this->assertSame('Omni&co Tech', $company['name']);
        $this->assertSame('https://omnitech.gupy.io/', $company['url']);
        $this->assertTrue($company['technology_only']);
    }


    public function test_tray_is_registered_as_a_technology_only_gupy_source(): void
    {
        $company = config('vacancy_sources.gupy.companies.tray');

        $this->assertSame('Tray Plataforma de E-commerce', $company['name']);
        $this->assertSame('https://tray.gupy.io/', $company['url']);
        $this->assertTrue($company['technology_only']);
    }

    public function test_tempo_assist_is_registered_as_a_technology_only_gupy_source(): void
    {
        $company = config('vacancy_sources.gupy.companies.tempo-assist');

        $this->assertSame('Tempo Assist', $company['name']);
        $this->assertSame('https://tempo.gupy.io/', $company['url']);
        $this->assertTrue($company['technology_only']);
    }

}
