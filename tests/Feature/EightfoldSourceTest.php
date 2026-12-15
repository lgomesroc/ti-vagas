<?php

namespace Tests\Feature;

use App\Services\VacancySourceFactory;
use App\Sources\EightfoldSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EightfoldSourceTest extends TestCase
{
    public function test_it_collects_recent_brazilian_technology_role_from_mercado_livre(): void
    {
        Http::fake([
            'mercadolibre.eightfold.ai/api/pcsx/search*' => Http::response([
                'data' => [
                    'count' => 1,
                    'positions' => [[
                        'id' => '45800001',
                        'name' => 'Software Engineer - Early Career',
                        'positionUrl' => '/careers/job/45800001',
                        'postedTs' => now()->subDays(2)->timestamp,
                        'standardizedLocations' => ['São Paulo, Brazil'],
                        'jobDescription' => '<p>Buscamos profissional com experiência em desenvolvimento de software. Você atuará na criação de serviços e APIs usando Java.</p>',
                    ]],
                ],
            ]),
        ]);

        $source = new EightfoldSource(
            companyKey: 'mercadolibre',
            tenant: 'mercadolibre',
            domain: 'mercadolibre.com',
            companyName: 'Mercado Livre',
        );

        $vacancies = array_values($source->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('Mercado Livre', $vacancies[0]['company']);
        $this->assertSame('mercadolibre:45800001', $vacancies[0]['external_id']);
        $this->assertSame(
            'https://mercadolibre.eightfold.ai/careers/job/45800001',
            $vacancies[0]['application_url']
        );
        $this->assertSame('Buscamos profissional com experiência em desenvolvimento de software. Você atuará na criação de serviços e APIs usando Java.', $vacancies[0]['description']);
        $this->assertNotNull($vacancies[0]['original_published_at']);
    }

    public function test_it_loads_description_from_position_details_when_not_in_search_result(): void
    {
        Http::fake([
            'mercadolibre.eightfold.ai/api/pcsx/search*' => Http::response([
                'data' => [
                    'count' => 1,
                    'positions' => [[
                        'id' => '45800002',
                        'name' => 'Analista de Suporte Técnico',
                        'positionUrl' => '/careers/job/45800002',
                        'creationTs' => now()->subDays(3)->timestamp,
                        'locations' => ['Rio de Janeiro, Brazil'],
                    ]],
                ],
            ]),
            'mercadolibre.eightfold.ai/api/pcsx/position_details*' => Http::response([
                'data' => [
                    'jobDescription' => '<p>Buscamos profissional com experiência em suporte técnico a sistemas, redes e infraestrutura. Você será responsável pelo atendimento.</p>',
                ],
            ]),
        ]);

        $vacancies = array_values((new EightfoldSource(
            companyKey: 'mercadolibre',
            tenant: 'mercadolibre',
            domain: 'mercadolibre.com',
            companyName: 'Mercado Livre',
        ))->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('Analista de Suporte Técnico', $vacancies[0]['title']);
        Http::assertSent(fn ($request) => str_contains($request->url(), '/api/pcsx/position_details'));
    }

    public function test_it_discards_stale_and_senior_jobs(): void
    {
        Http::fake([
            'mercadolibre.eightfold.ai/api/pcsx/search*' => Http::response([
                'data' => [
                    'count' => 2,
                    'positions' => [
                        [
                            'id' => 'old',
                            'name' => 'Software Engineer - Early Career',
                            'postedTs' => now()->subDays(75)->timestamp,
                            'locations' => ['Brazil'],
                            'job_description' => 'Develop software services.',
                        ],
                        [
                            'id' => 'senior',
                            'name' => 'Senior Software Engineer',
                            'postedTs' => now()->subDays(2)->timestamp,
                            'locations' => ['Brazil'],
                            'job_description' => 'Develop software services.',
                        ],
                    ],
                ],
            ]),
        ]);

        $this->assertCount(0, (new EightfoldSource(
            companyKey: 'mercadolibre',
            tenant: 'mercadolibre',
            domain: 'mercadolibre.com',
            companyName: 'Mercado Livre',
        ))->fetch());
    }

    public function test_it_rejects_non_brazil_locations_even_when_the_role_is_in_portuguese(): void
    {
        Http::fake([
            'mercadolibre.eightfold.ai/api/pcsx/search*' => Http::response([
                'data' => [
                    'count' => 1,
                    'positions' => [[
                        'id' => 'foreign',
                        'name' => 'Desenvolvedor de Software',
                        'postedTs' => now()->subDays(2)->timestamp,
                        'standardizedLocations' => ['Montevideo, Uruguay'],
                        'jobDescription' => 'Buscamos profissional com experiência em desenvolvimento de software. Você atuará na criação de APIs.',
                    ]],
                ],
            ]),
        ]);

        $this->assertCount(0, (new EightfoldSource(
            companyKey: 'mercadolibre',
            tenant: 'mercadolibre',
            domain: 'mercadolibre.com',
            companyName: 'Mercado Livre',
        ))->fetch());
    }

    public function test_it_rejects_english_descriptions_for_brazilian_roles_without_portuguese_language_metadata(): void
    {
        Http::fake([
            'mercadolibre.eightfold.ai/api/pcsx/search*' => Http::response([
                'data' => [
                    'count' => 1,
                    'positions' => [[
                        'id' => 'english-brazil',
                        'name' => 'Software Engineer',
                        'postedTs' => now()->subDays(2)->timestamp,
                        'standardizedLocations' => ['São Paulo, Brazil'],
                        'jobDescription' => 'We are looking for an experienced software engineer to build scalable applications.',
                    ]],
                ],
            ]),
        ]);

        $this->assertCount(0, (new EightfoldSource(
            companyKey: 'mercadolibre',
            tenant: 'mercadolibre',
            domain: 'mercadolibre.com',
            companyName: 'Mercado Livre',
        ))->fetch());
    }

    public function test_factory_registers_mercado_livre_eightfold_source(): void
    {
        config([
            'vacancy_sources.eightfold.companies.mercadolibre' => [
                'name' => 'Mercado Livre',
                'tenant' => 'mercadolibre',
                'domain' => 'mercadolibre.com',
            ],
        ]);

        $source = app(VacancySourceFactory::class)->make('eightfold-mercadolibre');

        $this->assertInstanceOf(EightfoldSource::class, $source);
        $this->assertSame('eightfold-mercadolibre', $source->name());
    }

    public function test_factory_registers_ericsson_eightfold_source(): void
    {
        $config = [
            'name' => 'Ericsson',
            'tenant' => 'ericsson',
            'domain' => 'ericsson.com',
            'career_url' => 'https://jobs.ericsson.com/careers',
        ];

        $this->assertSame($config, config('vacancy_sources.eightfold.companies.ericsson'));

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/eightfold.php';
        $this->assertSame($config, $fragment['eightfold']['companies']['ericsson']);

        $source = app(VacancySourceFactory::class)->make('eightfold-ericsson');
        $this->assertInstanceOf(EightfoldSource::class, $source);
        $this->assertSame('eightfold-ericsson', $source->name());
    }

}
