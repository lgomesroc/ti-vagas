<?php

namespace Tests\Feature;

use App\Services\VacancyLocationFilter;
use App\Services\VacancySourceFactory;
use App\Sources\BambooHrGlobalSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BambooHrGlobalSourceTest extends TestCase
{
    private const LIST_URL = 'https://example.bamboohr.com/careers/list';
    private const DETAIL_URL = 'https://example.bamboohr.com/careers/123/detail';

    public function test_it_imports_brazilian_jobs_from_the_public_bamboohr_endpoints(): void
    {
        Http::fake([
            self::LIST_URL => Http::response([
                'meta' => ['totalCount' => 1],
                'result' => [[
                    'id' => '123',
                    'jobOpeningName' => 'Desenvolvedor PHP Júnior',
                    'location' => ['city' => 'Rio de Janeiro', 'state' => 'RJ'],
                ]],
            ]),
            self::DETAIL_URL => Http::response(['result' => ['jobOpening' => [
                'jobOpeningName' => 'Desenvolvedor PHP Júnior',
                'description' => '<p>Desenvolvimento com PHP e Laravel.</p>',
                'datePosted' => '2026-12-04',
                'location' => [
                    'city' => 'Rio de Janeiro',
                    'state' => 'RJ',
                    'addressCountry' => 'Brazil',
                ],
                'locationType' => 2,
                'employmentStatusLabel' => 'Full-Time',
                'compensation' => 'R$ 4.000 - R$ 6.000',
                'jobOpeningShareUrl' => 'https://example.bamboohr.com/careers/123',
            ]]]),
        ]);

        $source = new BambooHrGlobalSource(
            companies: ['example' => ['name' => 'Empresa Exemplo']],
            requestDelayMs: 0,
            locationFilter: new VacancyLocationFilter(),
        );

        $vacancies = $source->fetch();

        $this->assertSame('bamboohr-global', $source->name());
        $this->assertCount(1, $vacancies);
        $this->assertSame('Desenvolvedor PHP Júnior', $vacancies[0]['title']);
        $this->assertSame('Empresa Exemplo', $vacancies[0]['company']);
        $this->assertSame('Rio de Janeiro, RJ, Brasil', $vacancies[0]['location']);
        $this->assertSame('Tempo integral', $vacancies[0]['employment_type']);
        $this->assertSame('R$ 4.000 - R$ 6.000', $vacancies[0]['salary']);
        $this->assertSame('example:123', $vacancies[0]['external_id']);
        $this->assertSame('https://example.bamboohr.com/careers/123', $vacancies[0]['application_url']);
        $this->assertSame('2026-12-04T00:00:00+00:00', $vacancies[0]['original_published_at']);
        $this->assertStringContainsString('PHP e Laravel', $vacancies[0]['description']);
        Http::assertSentCount(2);
    }

    public function test_it_discards_jobs_without_a_verifiable_publication_date(): void
    {
        Http::fake([
            self::LIST_URL => Http::response([
                'meta' => ['totalCount' => 1],
                'result' => [['id' => '123', 'jobOpeningName' => 'Desenvolvedor']],
            ]),
            self::DETAIL_URL => Http::response(['result' => ['jobOpening' => [
                'jobOpeningName' => 'Desenvolvedor',
                'description' => '<p>Descrição.</p>',
                'location' => ['city' => 'Rio de Janeiro', 'addressCountry' => 'Brazil'],
            ]]]),
        ]);

        $this->assertSame([], collect($this->source()->fetch())->all());
    }

    public function test_it_discards_jobs_outside_brazil(): void
    {
        Http::fake([
            self::LIST_URL => Http::response([
                'meta' => ['totalCount' => 1],
                'result' => [['id' => '123', 'jobOpeningName' => 'Developer']],
            ]),
            self::DETAIL_URL => Http::response(['result' => ['jobOpening' => [
                'jobOpeningName' => 'Developer',
                'description' => '<p>Backend development.</p>',
                'datePosted' => '2026-12-04',
                'location' => ['city' => 'Austin', 'state' => 'Texas', 'addressCountry' => 'United States'],
            ]]]),
        ]);

        $this->assertSame([], collect($this->source()->fetch())->all());
    }

    public function test_it_rejects_incomplete_list_responses(): void
    {
        Http::fake([
            self::LIST_URL => Http::response([
                'meta' => ['totalCount' => 2],
                'result' => [['id' => '123']],
            ]),
        ]);

        $this->assertSame([], collect($this->source()->fetch())->all());
        Http::assertSentCount(1);
    }

    public function test_factory_registers_the_global_bamboohr_source(): void
    {
        config(['vacancy_sources.bamboohr.companies' => []]);
        $factory = app(VacancySourceFactory::class);
        $this->assertArrayHasKey('bamboohr-global', $factory->all());
    }

    private function source(): BambooHrGlobalSource
    {
        return new BambooHrGlobalSource(
            companies: ['example' => ['name' => 'Empresa Exemplo']],
            requestDelayMs: 0,
            locationFilter: new VacancyLocationFilter(),
        );
    }
}
