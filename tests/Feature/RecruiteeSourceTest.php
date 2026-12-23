<?php

namespace Tests\Feature;

use App\Sources\RecruiteeSource;
use App\Services\VacancySourceFactory;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RecruiteeSourceTest extends TestCase
{
    public function test_it_normalizes_a_published_brazilian_offer_from_the_careers_api(): void
    {
        Http::fake([
            'https://cpqd.recruitee.com/api/offers/' => Http::response([
                'offers' => [[
                    'id' => 12345,
                    'title' => 'Desenvolvedor PHP Júnior',
                    'description' => '<p>Desenvolvimento de aplicações.</p>',
                    'requirements' => '<p>PHP e Laravel.</p>',
                    'city' => 'Campinas',
                    'country' => 'Brazil',
                    'remote' => true,
                    'hybrid' => false,
                    'on_site' => false,
                    'employment_type_code' => 'fulltime',
                    'published_at' => '2026-12-20T10:00:00Z',
                    'careers_url' => 'https://cpqd.recruitee.com/o/desenvolvedor-php-junior',
                ]],
            ]),
        ]);

        $source = new RecruiteeSource(
            companyKey: 'cpqd',
            companyName: 'CPQD',
            baseUrl: 'https://cpqd.recruitee.com',
        );

        $vacancies = collect($source->fetch())->all();

        $this->assertCount(1, $vacancies);
        $this->assertSame('Desenvolvedor PHP Júnior', $vacancies[0]['title']);
        $this->assertSame('CPQD', $vacancies[0]['company']);
        $this->assertSame('12345', $vacancies[0]['external_id']);
        $this->assertSame('Remoto', $vacancies[0]['work_model']);
        $this->assertSame('Tempo integral', $vacancies[0]['employment_type']);
        $this->assertSame(
            'https://cpqd.recruitee.com/o/desenvolvedor-php-junior',
            $vacancies[0]['application_url']
        );
        $this->assertSame('2026-12-20T10:00:00+00:00', $vacancies[0]['original_published_at']);
        $this->assertStringContainsString('PHP e Laravel.', $vacancies[0]['description']);

        Http::assertSent(fn ($request) =>
            $request->url() === 'https://cpqd.recruitee.com/api/offers/'
            && $request->hasHeader('Accept', 'application/json')
            && !$request->hasHeader('X-Careers-Sites-Token')
        );
    }

    public function test_it_sends_the_optional_careers_site_token_when_configured(): void
    {
        Http::fake([
            'https://example.recruitee.com/api/offers/' => Http::response(['offers' => []]),
        ]);

        $source = new RecruiteeSource(
            companyKey: 'example',
            companyName: 'Empresa Exemplo',
            baseUrl: 'https://example.recruitee.com',
            apiToken: 'test-careers-token',
        );

        $this->assertSame([], collect($source->fetch())->all());

        Http::assertSent(fn ($request) =>
            $request->hasHeader('X-Careers-Sites-Token', 'test-careers-token')
        );
    }

    public function test_it_does_not_import_offers_without_an_original_publication_date(): void
    {
        Http::fake([
            'https://example.recruitee.com/api/offers/' => Http::response([
                'offers' => [[
                    'id' => 10,
                    'title' => 'Analista de Sistemas',
                    'description' => 'Atuação com sistemas corporativos.',
                    'city' => 'Campinas',
                    'country' => 'Brazil',
                    'created_at' => '2026-12-20T10:00:00Z',
                    'careers_url' => 'https://example.recruitee.com/o/analista',
                ]],
            ]),
        ]);

        $source = new RecruiteeSource('example', 'Empresa Exemplo', 'https://example.recruitee.com');

        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_it_excludes_offers_outside_brazil(): void
    {
        Http::fake([
            'https://example.recruitee.com/api/offers/' => Http::response([
                'offers' => [[
                    'id' => 11,
                    'title' => 'Software Engineer',
                    'description' => 'Software development.',
                    'city' => 'Lisbon',
                    'country' => 'Portugal',
                    'published_at' => '2026-12-20T10:00:00Z',
                    'careers_url' => 'https://example.recruitee.com/o/software-engineer',
                ]],
            ]),
        ]);

        $source = new RecruiteeSource('example', 'Empresa Exemplo', 'https://example.recruitee.com');

        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_recruitee_companies_are_registered_in_the_source_factory(): void
    {
        config([
            'vacancy_sources.recruitee.companies.example' => [
                'name' => 'Empresa Exemplo',
                'url' => 'https://example.recruitee.com',
                'api_token' => 'optional-token',
            ],
        ]);

        $sources = app(VacancySourceFactory::class)->all();

        $this->assertArrayHasKey('recruitee:example', $sources);
        $this->assertInstanceOf(RecruiteeSource::class, $sources['recruitee:example']);
    }
    public function test_cpqd_is_registered_on_its_official_recruitee_careers_site(): void
    {
        $company = config('vacancy_sources.recruitee.companies.cpqd');
        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/recruitee.php';

        $this->assertSame('CPQD', $company['name']);
        $this->assertSame('https://cpqd.recruitee.com', $company['url']);
        $this->assertSame(
            $company,
            $fragment['recruitee']['companies']['cpqd']
        );

        $sources = app(VacancySourceFactory::class)->all();

        $this->assertArrayHasKey('recruitee:cpqd', $sources);
        $this->assertInstanceOf(RecruiteeSource::class, $sources['recruitee:cpqd']);
    }

}
