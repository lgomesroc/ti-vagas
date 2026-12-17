<?php

namespace Tests\Feature;

use App\Services\VacancySourceFactory;
use App\Sources\SolidesSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SolidesSourceTest extends TestCase
{
    public function test_lw_tecnologia_is_registered_with_its_verified_solides_portal(): void
    {
        $company = config('vacancy_sources.solides.companies.lwtecnologia');

        $this->assertSame('LW Tecnologia', $company['name']);
        $this->assertSame('lwtecnologia', $company['slug']);
        $this->assertSame(
            'https://lwtecnologia.vagas.solides.com.br',
            $company['url']
        );
    }

    public function test_cruzeiro_sao_paulo_gremio_and_fortaleza_are_registered_with_their_solides_boards(): void
    {
        $expected = [
            'cruzeiro' => [
                'Cruzeiro Esporte Clube SAF',
                'cruzeiro',
                'https://cruzeiro.vagas.solides.com.br/',
            ],
            'sao-paulo-futebol-clube' => [
                'São Paulo Futebol Clube',
                'saopaulofc',
                'https://saopaulofc.vagas.solides.com.br/',
            ],
            'gremio' => [
                'Grêmio Foot-Ball Porto Alegrense',
                'gremio',
                'https://gremio.vagas.solides.com.br/',
            ],
            'fortaleza-ec' => [
                'Fortaleza Esporte Clube SAF',
                'fortalezaesporteclubesaf',
                'https://fortalezaesporteclubesaf.vagas.solides.com.br/',
            ],
        ];

        foreach ($expected as $key => [$name, $slug, $url]) {
            $company = config("vacancy_sources.solides.companies.{$key}");

            $this->assertSame($name, $company['name']);
            $this->assertSame($slug, $company['slug']);
            $this->assertSame($url, $company['url']);
        }
    }

    public function test_botafogo_is_registered_with_its_verified_solides_portal(): void
    {
        $company = config('vacancy_sources.solides.companies.botafogo');

        $this->assertSame('Botafogo de Futebol e Regatas', $company['name']);
        $this->assertSame('botafogofr', $company['slug']);
        $this->assertSame(
            'https://botafogofr.vagas.solides.com.br',
            $company['url']
        );
    }

    public function test_flamengo_is_registered_with_its_verified_solides_portal(): void
    {
        $company = config('vacancy_sources.solides.companies.flamengo');

        $this->assertSame('Clube de Regatas do Flamengo', $company['name']);
        $this->assertSame('flamengo', $company['slug']);
        $this->assertSame(
            'https://flamengo.vagas.solides.com.br',
            $company['url']
        );
    }

    public function test_factory_registers_ateliware_in_the_global_solides_source(): void
    {
        $factory = app(\App\Services\VacancySourceFactory::class);

        $this->assertArrayHasKey('solides:ateliware', $factory->all());
    }

    public function test_it_collects_recent_company_jobs_using_the_original_created_at_date(): void
    {
        $publishedAt = now('UTC')->subDays(10)->startOfDay();

        Http::fake([
            'apigw.solides.com.br/jobs/v3/companies/nethouserj/vacancies*' => Http::response([
                'totalPages' => 1,
                'currentPage' => 1,
                'count' => 1,
                'data' => [[
                    'id' => 831454,
                    'title' => 'Analista de Suporte e Redes N1 Júnior',
                    'description' => '<p>Suporte técnico e redes.</p>',
                    'currentState' => 'em_andamento',
                    'companyName' => 'NHT FIBER LTDA',
                    'city' => ['name' => 'Rio de Janeiro'],
                    'state' => ['name' => 'Rio de Janeiro', 'code' => 'RJ'],
                    'address' => [
                        'country' => ['name' => 'Brasil'],
                        'latitude' => null,
                        'longitude' => null,
                    ],
                    'slug' => 'nethouserj',
                    'jobType' => 'presencial',
                    'homeOffice' => false,
                    'salary' => [
                        'showRangeToApplicant' => true,
                        'initialRange' => 1600,
                        'finalRange' => 2200,
                    ],
                    'recruitmentContractType' => [
                        ['name' => 'CLT'],
                    ],
                    'createdAt' => $publishedAt->toDateString(),
                    'isHiddenJob' => false,
                    'isDisabled' => false,
                    'hardSkills' => [['name' => 'Suporte TI']],
                    'benefits' => [['name' => 'Vale transporte']],
                ]],
            ], 200),
        ]);

        $source = new SolidesSource(
            companyKey: 'nethouserj',
            companyName: 'NHT FIBER LTDA',
            slug: 'nethouserj',
            careerPageUrl: 'https://nethouserj.vagas.solides.com.br',
        );

        $vacancies = collect($source->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('NHT FIBER LTDA', $vacancies[0]['company']);
        $this->assertSame('solides:nethouserj:831454', $vacancies[0]['external_id']);
        $this->assertSame(
            'https://nethouserj.vagas.solides.com.br/vaga/831454',
            $vacancies[0]['application_url']
        );
        $this->assertSame('Presencial', $vacancies[0]['work_model']);
        $this->assertSame('CLT', $vacancies[0]['employment_type']);
        $this->assertSame('R$ 1.600 - R$ 2.200', $vacancies[0]['salary']);

        $this->assertSame(
            $publishedAt->toIso8601String(),
            $vacancies[0]['original_published_at']
        );

        $this->assertStringContainsString('Suporte TI', $vacancies[0]['description']);

        Http::assertSentCount(1);
    }

    public function test_it_discards_jobs_older_than_60_days(): void
    {
        Http::fake([
            'apigw.solides.com.br/jobs/v3/companies/nethouserj/vacancies*' => Http::response([
                'totalPages' => 1,
                'data' => [[
                    'id' => 831454,
                    'title' => 'Analista de Suporte e Redes N1 Júnior',
                    'description' => '<p>Suporte técnico e redes.</p>',
                    'currentState' => 'em_andamento',
                    'city' => ['name' => 'Rio de Janeiro'],
                    'state' => ['name' => 'Rio de Janeiro', 'code' => 'RJ'],
                    'jobType' => 'presencial',
                    'createdAt' => '2026-04-16',
                    'isHiddenJob' => false,
                    'isDisabled' => false,
                ]],
            ], 200),
        ]);

        $source = new SolidesSource(
            companyKey: 'nethouserj',
            companyName: 'NHT FIBER LTDA',
            slug: 'nethouserj',
            careerPageUrl: 'https://nethouserj.vagas.solides.com.br',
        );

        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_it_discards_jobs_without_a_reliable_original_publication_date(): void
    {
        Http::fake([
            'apigw.solides.com.br/jobs/v3/companies/nethouserj/vacancies*' => Http::response([
                'totalPages' => 1,
                'data' => [[
                    'id' => 739739,
                    'title' => 'Analista de Suporte N2 - Redes',
                    'description' => '<p>Suporte de redes.</p>',
                    'currentState' => 'em_andamento',
                    'city' => ['name' => 'Rio de Janeiro'],
                    'state' => ['name' => 'Rio de Janeiro', 'code' => 'RJ'],
                    'jobType' => 'presencial',
                    'isHiddenJob' => false,
                    'isDisabled' => false,
                ]],
            ], 200),
        ]);

        $source = new SolidesSource(
            companyKey: 'nethouserj',
            companyName: 'NHT FIBER LTDA',
            slug: 'nethouserj',
            careerPageUrl: 'https://nethouserj.vagas.solides.com.br',
        );

        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_it_respects_the_api_maximum_page_size_and_reads_all_pages(): void
    {
        Http::fake(function ($request) {
            parse_str(parse_url($request->url(), PHP_URL_QUERY) ?? '', $query);

            if (($query['page'] ?? '1') === '1') {
                return Http::response([
                    'totalPages' => 2,
                    'data' => [],
                ], 200);
            }

            return Http::response([
                'totalPages' => 2,
                'data' => [],
            ], 200);
        });

        $source = new SolidesSource(
            companyKey: 'nethouserj',
            companyName: 'NHT FIBER LTDA',
            slug: 'nethouserj',
            careerPageUrl: 'https://nethouserj.vagas.solides.com.br',
            pageSize: 100,
        );

        $this->assertSame([], collect($source->fetch())->all());

        Http::assertSent(function ($request) {
            parse_str(parse_url($request->url(), PHP_URL_QUERY) ?? '', $query);

            return ($query['take'] ?? null) === '25';
        });
    }

    public function test_solides_tecnologia_is_registered_with_its_verified_solides_portal(): void
    {
        $company = config('vacancy_sources.solides.companies.solides-tecnologia');

        $this->assertSame('Sólides Tecnologia', $company['name']);
        $this->assertSame('solides', $company['slug']);
        $this->assertSame(
            'https://solides.vagas.solides.com.br',
            $company['url']
        );

        $factory = app(\App\Services\VacancySourceFactory::class);

        $this->assertArrayHasKey('solides:solides-tecnologia', $factory->all());
    }

    public function test_logcomex_is_registered_with_its_verified_solides_portal(): void
    {
        $company = config('vacancy_sources.solides.companies.logcomex');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/solides.php';

        $this->assertSame('Logcomex', $company['name']);
        $this->assertSame('logcomex', $company['slug']);
        $this->assertSame('https://logcomex.vagas.solides.com.br', $company['url']);
        $this->assertSame($company, $fragment['solides']['companies']['logcomex']);

        $factory = app(\App\Services\VacancySourceFactory::class);
        $this->assertArrayHasKey('solides:logcomex', $factory->all());
    }
    public function test_gsoft_do_brasil_is_registered_with_its_verified_solides_portal(): void
    {
        $company = config('vacancy_sources.solides.companies.gsoft');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/solides.php';

        $this->assertSame('Gsoft do Brasil', $company['name']);
        $this->assertSame('gsoft', $company['slug']);
        $this->assertSame(
            'https://gsoft.vagas.solides.com.br',
            $company['url']
        );
        $this->assertSame($company, $fragment['solides']['companies']['gsoft']);

        $factory = app(VacancySourceFactory::class);
        $this->assertArrayHasKey('solides:gsoft', $factory->all());
    }


    public function test_t2m_test_to_market_is_registered_with_its_verified_solides_portal(): void
    {
        $company = config('vacancy_sources.solides.companies.t2m');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/solides.php';

        $this->assertSame('T2M – Test to Market', $company['name']);
        $this->assertSame('t2mlab', $company['slug']);
        $this->assertSame('https://t2mlab.vagas.solides.com.br', $company['url']);
        $this->assertSame($company, $fragment['solides']['companies']['t2m']);

        $factory = app(VacancySourceFactory::class);
        $this->assertArrayHasKey('solides:t2m', $factory->all());
    }

}
