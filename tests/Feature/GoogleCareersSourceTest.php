<?php

namespace Tests\Feature;

use App\Services\VacancySourceFactory;
use App\Services\VacancyLocationFilter;
use App\Sources\GoogleCareersSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleCareersSourceTest extends TestCase
{
    public function test_it_discovers_brazil_job_pages_and_imports_only_with_original_posting_date(): void
    {
        $listingUrl = 'https://www.google.com/about/careers/applications/jobs/results?location=Brazil&page=0';
        $detailUrl = 'https://www.google.com/about/careers/applications/jobs/results/123456789-software-engineer';

        Http::fake([
            $listingUrl => Http::response('<a href="/about/careers/applications/jobs/results/123456789-software-engineer">Software Engineer</a>'),
            $detailUrl => Http::response(<<<'HTML'
                <html><head>
                    <script type="application/ld+json">
                    {
                        "@context": "https://schema.org",
                        "@type": "JobPosting",
                        "datePosted": "2026-12-01",
                        "description": "Software development and backend engineering.",
                        "jobLocation": {"address": {"addressLocality": "São Paulo", "addressCountry": "Brazil"}},
                        "employmentType": "FULL_TIME"
                    }
                    </script>
                </head><body><main>
                    <h1>Software Engineer Júnior</h1>
                    <p>Google place São Paulo, Brazil bar_chart Junior</p>
                </main></body></html>
                HTML),
        ]);

        $source = new GoogleCareersSource();
        $vacancies = collect($source->fetch())->all();

        $this->assertCount(1, $vacancies);
        $this->assertSame('Google', $vacancies[0]['company']);
        $this->assertSame('google-careers:123456789', $vacancies[0]['external_id']);
        $this->assertSame('2026-12-01', $vacancies[0]['original_published_at']);
        $this->assertSame($detailUrl, $vacancies[0]['application_url']);
    }

    public function test_it_does_not_import_a_job_without_a_verifiable_original_posting_date(): void
    {
        $listingUrl = 'https://www.google.com/about/careers/applications/jobs/results?location=Brazil&page=0';
        $detailUrl = 'https://www.google.com/about/careers/applications/jobs/results/123456789-software-engineer';

        Http::fake([
            $listingUrl => Http::response('<a href="/about/careers/applications/jobs/results/123456789-software-engineer">Software Engineer</a>'),
            $detailUrl => Http::response('<html><body><main><h1>Software Engineer Júnior</h1><p>Google place São Paulo, Brazil bar_chart Junior</p><p>Backend development.</p></main></body></html>'),
        ]);

        $source = new GoogleCareersSource();
        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_google_careers_is_registered_in_the_source_factory(): void
    {
        $source = app(VacancySourceFactory::class)->make('google-careers');
        $this->assertInstanceOf(GoogleCareersSource::class, $source);
    }
}
