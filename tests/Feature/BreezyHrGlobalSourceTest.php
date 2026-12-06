<?php

namespace Tests\Feature;

use App\Services\VacancyLocationFilter;
use App\Services\VacancySourceFactory;
use App\Sources\BreezyHrGlobalSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BreezyHrGlobalSourceTest extends TestCase
{
    private const FEED_URL = 'https://acme.breezy.hr/json';
    private const JOB_URL = 'https://acme.breezy.hr/p/job-123-backend-developer';

    public function test_it_imports_brazilian_jobs_from_the_public_json_feed_and_detail_page(): void
    {
        Http::fake([
            self::FEED_URL => Http::response(json_encode($this->feed([
                $this->job(),
                $this->job([
                    'id' => 'foreign-456',
                    'url' => 'https://acme.breezy.hr/p/foreign-456-engineer',
                    'location' => [
                        'country' => ['name' => 'United States'],
                        'state' => ['name' => 'California'],
                        'city' => 'San Francisco',
                        'name' => 'San Francisco, CA',
                    ],
                    'locations' => [[
                        'country' => ['name' => 'United States'],
                        'state' => ['name' => 'California'],
                        'city' => 'San Francisco',
                        'name' => 'San Francisco, CA',
                    ]],
                ]),
            ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 200, ['Content-Type' => 'application/json']),
            self::JOB_URL => Http::response($this->jobPage(), 200, [
                'Content-Type' => 'text/html',
            ]),
        ]);

        $source = $this->source();
        $vacancies = $source->fetch();

        $this->assertSame('breezy-hr-global', $source->name());
        $this->assertCount(1, $vacancies);
        $this->assertSame('Desenvolvedor Backend Júnior', $vacancies[0]['title']);
        $this->assertSame('Acme Tecnologia', $vacancies[0]['company']);
        $this->assertSame('São Paulo, São Paulo, Brazil', $vacancies[0]['location']);
        $this->assertSame('Presencial', $vacancies[0]['work_model']);
        $this->assertSame('Tempo integral', $vacancies[0]['employment_type']);
        $this->assertSame('R$ 4.000 - R$ 5.000', $vacancies[0]['salary']);
        $this->assertSame(self::JOB_URL, $vacancies[0]['application_url']);
        $this->assertSame('acme:job-123', $vacancies[0]['external_id']);
        $this->assertSame('2026-12-04T14:30:00+00:00', $vacancies[0]['original_published_at']);
        $this->assertStringContainsString('Laravel', $vacancies[0]['description']);

        Http::assertNotSent(fn ($request) => str_contains($request->url(), 'foreign-456'));
    }

    public function test_it_uses_the_html_description_fallback_when_json_ld_is_missing(): void
    {
        $fallbackUrl = 'https://acme.breezy.hr/p/job-789-support-analyst';

        Http::fake([
            self::FEED_URL => Http::response(json_encode($this->feed([
                $this->job([
                    'id' => 'job-789',
                    'url' => $fallbackUrl,
                    'published_date' => '2026-12-03T09:00:00Z',
                    'location' => [
                        'country' => ['name' => 'Brazil'],
                        'state' => ['name' => 'Rio de Janeiro'],
                        'city' => 'Rio de Janeiro',
                        'name' => 'Rio de Janeiro, Brazil',
                    ],
                    'locations' => [[
                        'country' => ['name' => 'Brazil'],
                        'state' => ['name' => 'Rio de Janeiro'],
                        'city' => 'Rio de Janeiro',
                        'name' => 'Rio de Janeiro, Brazil',
                    ]],
                ]),
            ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 200, ['Content-Type' => 'application/json']),
            $fallbackUrl => Http::response(
                '<html><body><div class="description"><p>Suporte técnico e atendimento de sistemas.</p></div></body></html>',
                200
            ),
        ]);

        $vacancies = $this->source()->fetch();

        $this->assertCount(1, $vacancies);
        $this->assertStringContainsString('Suporte técnico', $vacancies[0]['description']);
        $this->assertSame('2026-12-03T09:00:00+00:00', $vacancies[0]['original_published_at']);
    }

    public function test_it_skips_jobs_without_a_publication_date(): void
    {
        Http::fake([
            self::FEED_URL => Http::response(json_encode($this->feed([
                $this->job(['published_date' => '']),
            ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 200, ['Content-Type' => 'application/json']),
            self::JOB_URL => Http::response($this->jobPageWithoutDate()),
        ]);

        $this->assertCount(0, $this->source()->fetch());
    }

    public function test_it_rejects_job_urls_outside_the_tenant_domain(): void
    {
        $untrustedUrl = 'https://another-site.example/p/job-999';

        Http::fake([
            self::FEED_URL => Http::response(json_encode($this->feed([
                $this->job([
                    'id' => 'job-999',
                    'url' => $untrustedUrl,
                ]),
            ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 200, ['Content-Type' => 'application/json']),
        ]);

        $this->assertCount(0, $this->source()->fetch());
        Http::assertNotSent(fn ($request) => $request->url() === $untrustedUrl);
    }

    public function test_it_continues_when_one_tenant_feed_fails(): void
    {
        $secondFeed = 'https://other.breezy.hr/json';
        $secondJob = 'https://other.breezy.hr/p/job-456-backend';

        Http::fake([
            self::FEED_URL => Http::response('Unavailable', 503),
            $secondFeed => Http::response(json_encode($this->feed([
                $this->job([
                    'id' => 'job-456',
                    'url' => $secondJob,
                    'company' => ['name' => 'Other Company'],
                ]),
            ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 200, ['Content-Type' => 'application/json']),
            $secondJob => Http::response($this->jobPage()),
        ]);

        $source = new BreezyHrGlobalSource(
            companies: [
                'acme' => ['name' => 'Acme Tecnologia'],
                'other' => ['name' => 'Other Company'],
            ],
            locationFilter: new VacancyLocationFilter(),
        );

        $vacancies = $source->fetch();

        $this->assertCount(1, $vacancies);
        $this->assertSame('Other Company', $vacancies[0]['company']);
        $this->assertSame('other:job-456', $vacancies[0]['external_id']);
    }

    public function test_factory_registers_the_global_breezy_hr_source(): void
    {
        config(['vacancy_sources.breezy_hr.companies' => []]);

        $factory = app(VacancySourceFactory::class);

        $this->assertArrayHasKey('breezy-hr-global', $factory->all());
    }

    private function source(): BreezyHrGlobalSource
    {
        return new BreezyHrGlobalSource(
            companies: [
                'acme' => ['name' => 'Acme Tecnologia'],
            ],
            locationFilter: new VacancyLocationFilter(),
        );
    }

    private function feed(array $jobs): array
    {
        return $jobs;
    }

    private function job(array $overrides = []): array
    {
        return array_replace_recursive([
            'id' => 'job-123',
            'friendly_id' => 'job-123-backend-developer',
            'name' => 'Desenvolvedor Backend Júnior',
            'url' => self::JOB_URL,
            'published_date' => '2026-12-04T14:30:00Z',
            'type' => ['id' => 'fullTime', 'name' => 'Full-time'],
            'location' => [
                'country' => ['name' => 'Brazil'],
                'state' => ['name' => 'São Paulo'],
                'city' => 'São Paulo',
                'name' => 'São Paulo, São Paulo, Brazil',
                'is_remote' => false,
            ],
            'locations' => [[
                'country' => ['name' => 'Brazil'],
                'state' => ['name' => 'São Paulo'],
                'city' => 'São Paulo',
                'name' => 'São Paulo, São Paulo, Brazil',
                'is_remote' => false,
            ]],
            'salary' => 'R$ 4.000 - R$ 5.000',
        ], $overrides);
    }

    private function jobPageWithoutDate(): string
    {
        $structuredData = [
            '@type' => 'JobPosting',
            'description' => '<p>Descrição sem data.</p>',
        ];

        return '<html><head><script type="application/ld+json">'
            . json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            . '</script></head></html>';
    }

    private function jobPage(): string
    {
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'JobPosting',
            'description' => '<p>Atuação presencial. Desenvolvimento de APIs com PHP e Laravel.</p>',
            'datePosted' => '2026-12-04T14:30:00Z',
            'baseSalary' => [
                'currency' => 'BRL',
                'value' => [
                    'minValue' => 4000,
                    'maxValue' => 5000,
                ],
            ],
        ];

        return '<html><head><script type="application/ld+json">'
            . json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            . '</script></head><body><div class="description">Description</div></body></html>';
    }
}
