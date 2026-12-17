<?php

namespace Tests\Feature;

use App\Services\VacancySourceFactory;
use App\Sources\AvatureSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AvatureSourceTest extends TestCase
{
    public function test_it_collects_a_job_posting_from_the_configured_avature_portal(): void
    {
        $listingUrl = 'https://jobs.siemens.com/en_US/externaljobs/SearchJobs/';
        $detailUrl = 'https://jobs.siemens.com/en_US/externaljobs/JobDetail/531421';

        Http::fake(function ($request) use ($listingUrl, $detailUrl) {
            if (str_starts_with($request->url(), $listingUrl)) {
                return Http::response(
                    '<html><body><a href="/en_US/externaljobs/JobDetail/531421">Desenvolvedor PHP Júnior</a></body></html>'
                );
            }

            if ($request->url() === $detailUrl) {
                return Http::response(
                    '<html><head><script type="application/ld+json">'
                    . json_encode([
                        '@context' => 'https://schema.org',
                        '@type' => 'JobPosting',
                        'title' => 'Desenvolvedor PHP Júnior',
                        'description' => '<p>Desenvolvimento de aplicações em PHP e Laravel.</p>',
                        'datePosted' => '2026-12-10',
                        'employmentType' => 'FULL_TIME',
                        'jobLocation' => [[
                            'address' => [
                                'addressLocality' => 'São Paulo',
                                'addressRegion' => 'SP',
                                'addressCountry' => 'Brazil',
                            ],
                        ]],
                    ], JSON_THROW_ON_ERROR)
                    . '</script></head><body></body></html>'
                );
            }

            return Http::response('Unexpected URL: ' . $request->url(), 500);
        });

        $source = new AvatureSource(
            companyKey: 'siemens',
            companyName: 'Siemens',
            baseUrl: 'https://jobs.siemens.com',
            portal: 'en_US/externaljobs',
            maxPages: 1,
        );

        $vacancies = collect($source->fetch())->all();

        $this->assertCount(1, $vacancies);
        $this->assertSame('Siemens', $vacancies[0]['company']);
        $this->assertSame('Desenvolvedor PHP Júnior', $vacancies[0]['title']);
        $this->assertSame('avature:siemens:531421', $vacancies[0]['external_id']);
        $this->assertSame($detailUrl, $vacancies[0]['application_url']);
        $this->assertSame('2026-12-10T00:00:00+00:00', $vacancies[0]['original_published_at']);
        $this->assertStringContainsString('PHP e Laravel', $vacancies[0]['description']);
    }

    public function test_factory_registers_the_siemens_avature_source(): void
    {
        $sources = app(VacancySourceFactory::class)->all();

        $this->assertArrayHasKey('avature:siemens', $sources);
        $this->assertInstanceOf(AvatureSource::class, $sources['avature:siemens']);
    }
}
