<?php

namespace Tests\\Feature;

use App\\Services\\VacancyLocationFilter;
use App\\Services\\VacancySourceFactory;
use App\\Sources\\RipplingGlobalSource;
use Illuminate\\Support\\Facades\\Http;
use Tests\\TestCase;

class RipplingGlobalSourceTest extends TestCase
{
    private const LIST_URL = 'https://api.rippling.com/platform/api/ats/v2/board/acme/jobs';
    private const DETAIL_URL = 'https://api.rippling.com/platform/api/ats/v1/board/acme/jobs/job-123';

    public function test_it_imports_brazilian_jobs_from_the_public_rippling_api(): void
    {
        Http::fake([
            self::LIST_URL . '*' => Http::response([
                'items' => [$this->listingItem()],
                'page' => 0,
                'pageSize' => 100,
                'totalItems' => 1,
                'totalPages' => 1,
            ]),
            self::DETAIL_URL => Http::response($this->detail()),
        ]);

        $vacancies = $this->source()->fetch();

        $this->assertCount(1, $vacancies);
        $this->assertSame('Desenvolvedor PHP Júnior', $vacancies[0]['title']);
        $this->assertSame('Acme Tecnologia', $vacancies[0]['company']);
        $this->assertSame('São Paulo, São Paulo, Brasil', $vacancies[0]['location']);
        $this->assertSame('Híbrido', $vacancies[0]['work_model']);
        $this->assertSame('Tempo integral', $vacancies[0]['employment_type']);
        $this->assertSame('BRL 4000 - 6000 / YEAR', $vacancies[0]['salary']);
        $this->assertSame(
            'https://ats.rippling.com/acme/jobs/job-123',
            $vacancies[0]['application_url']
        );
        $this->assertSame('acme:job-123', $vacancies[0]['external_id']);
        $this->assertSame(
            '2026-12-04T10:30:00+00:00',
            $vacancies[0]['original_published_at']
        );
        $this->assertStringContainsString('Laravel', $vacancies[0]['description']);
    }

    public function test_it_deduplicates_repeated_job_ids_across_list_items(): void
    {
        Http::fake([
            self::LIST_URL . '*' => Http::response([
                'items' => [
                    $this->listingItem(),
                    $this->listingItem(['locations' => [[
                        'country' => 'Brazil',
                        'countryCode' => 'BR',
                        'city' => 'Rio de Janeiro',
                        'state' => 'Rio de Janeiro',
                        'name' => 'Rio de Janeiro, Brasil',
                        'workplaceType' => 'REMOTE',
                    ]]]),
                ],
                'page' => 0,
                'pageSize' => 100,
                'totalItems' => 2,
                'totalPages' => 1,
            ]),
            self::DETAIL_URL => Http::response($this->detail()),
        ]);

        $this->assertCount(1, $this->source()->fetch());
        Http::assertSentCount(2);
    }

    public function test_it_discards_jobs_without_a_publication_date(): void
    {
        Http::fake([
            self::LIST_URL . '*' => Http::response([
                'items' => [$this->listingItem()],
                'page' => 0,
                'pageSize' => 100,
                'totalItems' => 1,
                'totalPages' => 1,
            ]),
            self::DETAIL_URL => Http::response($this->detail(['createdOn' => null])),
        ]);

        $this->assertSame([], collect($this->source()->fetch())->all());
    }

    public function test_it_discards_jobs_outside_brazil(): void
    {
        Http::fake([
            self::LIST_URL . '*' => Http::response([
                'items' => [$this->listingItem([
                    'locations' => [[
                        'country' => 'United States',
                        'countryCode' => 'US',
                        'city' => 'Austin',
                        'state' => 'Texas',
                        'name' => 'Austin, Texas',
                        'workplaceType' => 'ON_SITE',
                    ]],
                ])],
                'page' => 0,
                'pageSize' => 100,
                'totalItems' => 1,
                'totalPages' => 1,
            ]),
            self::DETAIL_URL => Http::response($this->detail([
                'workLocations' => [[
                    'country' => 'United States',
                    'countryCode' => 'US',
                    'city' => 'Austin',
                    'state' => 'Texas',
                    'name' => 'Austin, Texas',
                    'workplaceType' => 'ON_SITE',
                ]],
            ])),
        ]);

        $this->assertSame([], collect($this->source()->fetch())->all());
    }

    public function test_factory_registers_the_global_rippling_source(): void
    {
        config(['vacancy_sources.rippling.companies' => []]);

        $factory = app(VacancySourceFactory::class);

        $this->assertArrayHasKey('rippling-global', $factory->all());
    }

    private function source(): RipplingGlobalSource
    {
        return new RipplingGlobalSource(
            companies: ['acme' => ['name' => 'Acme Tecnologia']],
            requestDelayMs: 0,
            locationFilter: new VacancyLocationFilter(),
        );
    }

    private function listingItem(array $overrides = []): array
    {
        return array_replace_recursive([
            'id' => 'job-123',
            'name' => 'Desenvolvedor PHP Júnior',
            'url' => 'https://ats.rippling.com/acme/jobs/job-123',
            'locations' => [[
                'country' => 'Brazil',
                'countryCode' => 'BR',
                'city' => 'São Paulo',
                'state' => 'São Paulo',
                'name' => 'São Paulo, São Paulo, Brasil',
                'workplaceType' => 'HYBRID',
            ]],
        ], $overrides);
    }

    private function detail(array $overrides = []): array
    {
        return array_replace_recursive([
            'id' => 'job-123',
            'name' => 'Desenvolvedor PHP Júnior',
            'createdOn' => '2026-12-04T10:30:00Z',
            'description' => [
                'company' => '<p>Empresa de tecnologia.</p>',
                'role' => '<p>Desenvolvimento de APIs com PHP e Laravel.</p>',
            ],
            'workLocations' => [[
                'country' => 'Brazil',
                'countryCode' => 'BR',
                'city' => 'São Paulo',
                'state' => 'São Paulo',
                'name' => 'São Paulo, São Paulo, Brasil',
                'workplaceType' => 'HYBRID',
            ]],
            'employmentType' => ['id' => 'full-time'],
            'payRangeDetails' => [[
                'currency' => 'BRL',
                'frequency' => 'YEAR',
                'rangeStart' => 4000,
                'rangeEnd' => 6000,
            ]],
        ], $overrides);
    }
}
