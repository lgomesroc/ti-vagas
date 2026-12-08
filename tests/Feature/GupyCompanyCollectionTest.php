<?php

namespace Tests\Feature;

use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GupyCompanyCollectionTest extends TestCase
{
    use RefreshDatabase;

    private const BASE = 'https://montreal.gupy.io';

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-05 12:00:00');
        Http::preventStrayRequests();
        config([
            'vacancy_sources.gupy.individual.request_delay_ms' => 0,
            'vacancy_sources.gupy.companies' => [],
            'vacancy_sources.gupy.targeted_companies' => [
                'montreal' => ['name' => 'Montreal', 'url' => self::BASE . '/', 'enabled' => true],
            ],
        ]);
    }

    private function page(array $pageProps, string $extra = ''): string
    {
        return '<html><body><script id="__NEXT_DATA__" type="application/json">'
            . json_encode(['props' => ['pageProps' => $pageProps]])
            . '</script>' . $extra . '</body></html>';
    }

    private function board(array $ids): string
    {
        return $this->page(['jobs' => array_map(fn ($id) => ['id' => $id], $ids)]);
    }

    private function job(int $id, array $overrides = [], string $extra = ''): string
    {
        return $this->page(['job' => array_merge([
            'id' => $id,
            'name' => 'Analista de Suporte e Infraestrutura Júnior',
            'description' => '<p>Suporte técnico em Windows e redes.</p>',
            'publishedAt' => '2026-11-20T10:00:00.000Z',
            'addressCity' => 'São Paulo',
            'addressState' => 'São Paulo',
            'addressStateShortName' => 'SP',
            'addressCountry' => 'Brasil',
            'addressCountryShortName' => 'BR',
            'workplaceType' => 'hybrid',
            'jobType' => 'vacancy_type_effective',
        ], $overrides)], $extra);
    }

    private function run_(array $options = ['--company' => 'montreal']): array
    {
        $code = Artisan::call('vacancies:collect-gupy-company', $options);

        return [$code, Artisan::output()];
    }

    public function test_gupy_boards_are_enabled_for_individual_collection(): void
    {
        $this->refreshApplication();

        Artisan::call('vacancies:collect-gupy-company', ['--list' => true]);
        $enabled = json_decode(trim(Artisan::output()), true);

        $this->assertIsArray($enabled);
        $this->assertContains('montreal', $enabled);
        $this->assertContains('senaicetiqt', $enabled);
    }

    public function test_it_imports_one_company_preserving_source_data_and_updates_without_erasing(): void
    {
        Http::fake([
            self::BASE . '/' => Http::response($this->board([1])),
            self::BASE . '/jobs/1' => Http::sequence()
                ->push($this->job(1))
                ->push($this->job(1, ['publishedAt' => '2026-12-01T10:00:00Z', 'workplaceType' => null, 'jobType' => null])),
        ]);

        $this->assertSame(0, $this->run_()[0]);
        $this->assertSame(0, $this->run_()[0]);

        $this->assertSame(1, Vacancy::count());
        $vacancy = Vacancy::first();
        $this->assertSame('gupy-global', $vacancy->source);
        $this->assertSame('1', $vacancy->external_id);
        $this->assertSame(self::BASE . '/jobs/1', $vacancy->application_url);
        $this->assertSame('São Paulo', $vacancy->city);
        $this->assertSame('SP', $vacancy->state_code);
        $this->assertSame('Híbrido', $vacancy->work_model);
        $this->assertSame('CLT', $vacancy->employment_type);
        // A fonte informou uma republicação em 01/12; a data mais recente deve prevalecer.
        $this->assertSame('2026-12-01', $vacancy->original_published_at->toDateString());
    }

    public function test_it_reads_the_whole_embedded_list_and_deduplicates(): void
    {
        $ids = range(1, 60);
        $fakes = [self::BASE . '/' => Http::response($this->board([...$ids, 1]))];
        foreach ($ids as $id) {
            $fakes[self::BASE . "/jobs/{$id}"] = Http::response($this->job($id));
        }
        Http::fake($fakes);

        [$code, $output] = $this->run_();

        $this->assertSame(0, $code, $output);
        $this->assertSame(60, Vacancy::count());
        Http::assertSentCount(61);
    }

    public function test_it_refuses_an_incomplete_paginated_board(): void
    {
        Http::fake([self::BASE . '/' => Http::response($this->page(['jobs' => [['id' => 1]], 'totalPages' => 3]))]);

        [$code, $output] = $this->run_();

        $this->assertSame(1, $code);
        $this->assertStringContainsString('paginação', $output);
    }

    public function test_unexpected_structure_and_http_errors_are_failures(): void
    {
        Http::fake([self::BASE . '/' => Http::sequence()
            ->push('<html>manutenção</html>')
            ->push('', 500)
            ->push($this->board([]))]);

        $this->assertSame(1, $this->run_()[0]);
        $this->assertSame(1, $this->run_()[0]);
        $this->assertSame(0, $this->run_()[0]);
    }

    public function test_all_isolates_failures_and_ignores_disabled_companies(): void
    {
        config(['vacancy_sources.gupy.companies' => [
            'quebrada' => ['name' => 'Quebrada', 'url' => 'https://quebrada.gupy.io/', 'enabled' => true],
            'desligada' => ['name' => 'Desligada', 'url' => 'https://desligada.gupy.io/'],
        ]]);
        config(['vacancy_sources.gupy.individual.enabled_by_default' => false]);
        Http::fake([
            'https://quebrada.gupy.io/' => Http::response('', 503),
            self::BASE . '/' => Http::response($this->board([1])),
            self::BASE . '/jobs/1' => Http::response($this->job(1)),
        ]);

        [$code, $output] = $this->run_(['--all' => true]);

        $this->assertSame(1, $code);
        $this->assertStringContainsString('Empresas com falha: quebrada', $output);
        $this->assertSame(1, Vacancy::count());
        Http::assertSentCount(3);
        $this->assertSame(1, $this->run_(['--company' => 'desligada'])[0]);
        $this->assertSame('["quebrada","montreal"]', trim($this->run_(['--list' => true])[1]));
    }

    public function test_filters_and_closed_jobs_are_reported_with_reasons(): void
    {
        Http::fake([
            self::BASE . '/' => Http::response($this->board([1, 2, 3, 4, 5])),
            self::BASE . '/jobs/1' => Http::response($this->job(1, ['name' => 'Analista de Suporte Pleno'])),
            self::BASE . '/jobs/2' => Http::response($this->job(2, ['jobType' => 'vacancy_type_internship'])),
            self::BASE . '/jobs/3' => Http::response($this->job(3, ['publishedAt' => '2026-08-01T00:00:00Z'])),
            self::BASE . '/jobs/4' => Http::response($this->job(4, [], '<button>Candidaturas encerradas</button>')),
            self::BASE . '/jobs/5' => Http::response('', 404),
        ]);

        [$code, $output] = $this->run_();

        $this->assertSame(0, $code, $output);
        $this->assertSame(0, Vacancy::count());
        foreach (['editorial_filter', 'internship_or_trainee', 'publication_older_than_60_days', 'source_reports_unavailable', 'job_not_found'] as $reason) {
            $this->assertStringContainsString($reason, $output);
        }
    }

    public function test_a_closed_job_expires_a_legacy_record(): void
    {
        Http::fake([
            self::BASE . '/' => Http::response($this->board([1])),
            self::BASE . '/jobs/1' => Http::sequence()
                ->push($this->job(1))
                ->push($this->job(1, ['expiresAt' => '2026-12-01'])),
        ]);
        $this->run_();
        Vacancy::first()->forceFill(['source' => 'gupy-montreal'])->save();

        $this->run_();

        $this->assertSame('expired', Vacancy::first()->availability_status);
    }

    public function test_a_failed_detail_marks_the_run_as_failed_but_keeps_the_others(): void
    {
        Http::fake([
            self::BASE . '/' => Http::response($this->board([1, 2])),
            self::BASE . '/jobs/1' => Http::response($this->job(1)),
            self::BASE . '/jobs/2' => Http::response('', 500),
        ]);

        $this->assertSame(1, $this->run_()[0]);
        $this->assertSame(1, Vacancy::count());
    }

    public function test_dry_run_writes_nothing(): void
    {
        Http::fake([
            self::BASE . '/' => Http::response($this->board([1])),
            self::BASE . '/jobs/1' => Http::response($this->job(1)),
        ]);

        [$code, $output] = $this->run_(['--company' => 'montreal', '--dry-run' => true]);

        $this->assertSame(0, $code, $output);
        $this->assertStringContainsString('passa no filtro editorial', $output);
        $this->assertSame(0, Vacancy::count());
    }
}
