<?php

namespace Tests\Feature;

use App\Sources\EtalentosSource;
use App\Services\VacancySourceFactory;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EtalentosSourceTest extends TestCase
{
    public function test_carsystem_is_registered_in_etalentos_and_factory_uses_the_dedicated_source(): void
    {
        $company = config('vacancy_sources.etalentos.companies.carsystem');

        $this->assertSame('Carsystem', $company['name']);
        $this->assertSame('https://cs.etalentos.com.br/oportunidades/', $company['url']);

        $sources = app(VacancySourceFactory::class)->all();

        $this->assertArrayHasKey('etalentos-carsystem', $sources);
        $this->assertInstanceOf(EtalentosSource::class, $sources['etalentos-carsystem']);
        $this->assertSame('etalentos-carsystem', $sources['etalentos-carsystem']->name());
    }

    public function test_it_collects_public_jobposting_from_company_career_page_details(): void
    {
        Http::fake([
            'https://cs.etalentos.com.br/oportunidades/' => Http::response(<<<'HTML'
                <html><body>
                    <a href="/jobs/7f7d4b3a/">Desenvolvedor PHP Júnior</a>
                </body></html>
                HTML, 200),
            'https://cs.etalentos.com.br/jobs/7f7d4b3a/' => Http::response(<<<'HTML'
                <html>
                    <head>
                        <script type="application/ld+json">
                        {
                            "@context": "https://schema.org",
                            "@type": "JobPosting",
                            "title": "Desenvolvedor PHP Júnior",
                            "description": "Atuar no desenvolvimento e manutenção de aplicações web com PHP e Laravel. Participar da criação de APIs REST, correção de defeitos, testes automatizados e evolução das soluções internas da empresa.",
                            "datePosted": "2026-12-18T10:00:00-03:00",
                            "identifier": {"value": "7f7d4b3a"},
                            "employmentType": "FULL_TIME",
                            "hiringOrganization": {"name": "Carsystem"},
                            "jobLocation": [{
                                "@type": "Place",
                                "address": {
                                    "@type": "PostalAddress",
                                    "addressLocality": "Rio de Janeiro",
                                    "addressRegion": "RJ",
                                    "addressCountry": "BR"
                                }
                            }]
                        }
                        </script>
                    </head>
                    <body><h1>Desenvolvedor PHP Júnior</h1></body>
                </html>
                HTML, 200),
        ]);

        $source = new EtalentosSource(
            sourceCompanyKey: 'carsystem',
            companyName: 'Carsystem',
            url: 'https://cs.etalentos.com.br/oportunidades/',
        );

        $vacancies = collect($source->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('Desenvolvedor PHP Júnior', $vacancies->first()['title']);
        $this->assertSame('Carsystem', $vacancies->first()['company']);
        $this->assertSame(
            'https://cs.etalentos.com.br/jobs/7f7d4b3a/',
            $vacancies->first()['application_url']
        );
        $this->assertStringStartsWith('etalentos-carsystem:', $vacancies->first()['external_id']);
        $this->assertSame('2026-12-18T10:00:00-03:00', $vacancies->first()['original_published_at']);
    }

    public function test_it_does_not_collect_the_global_etalentos_aggregator(): void
    {
        $company = config('vacancy_sources.etalentos.companies.carsystem');

        $this->assertStringNotContainsString('vagas.etalentos.com.br', $company['url']);
    }
}
