<?php

namespace Tests\Feature;

use App\Services\VacancySourceFactory;
use App\Sources\ConveniaSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ConveniaSourceTest extends TestCase
{
    public function test_atomic_solutions_is_registered_in_the_convenia_ats_and_official_career_page(): void
    {
        $ats = config('vacancy_sources.convenia.companies.atomic-solutions');
        $careerPage = config('vacancy_sources.own_career_pages.companies.atomic-solutions');

        $this->assertSame('Atomic Solutions', $ats['name']);
        $this->assertSame('https://atomicsolutions.convagas.com.br/', $ats['url']);
        $this->assertSame('Atomic Solutions', $careerPage['name']);
        $this->assertSame(
            'https://www.atomicsolutions.com.br/pt-br/trabalhe-conosco',
            $careerPage['url']
        );

        $sources = app(VacancySourceFactory::class)->all();
        $this->assertArrayHasKey('convenia-atomic-solutions', $sources);
        $this->assertInstanceOf(ConveniaSource::class, $sources['convenia-atomic-solutions']);
        $this->assertArrayHasKey('career-page:atomic-solutions', $sources);
    }

    public function test_it_collects_public_jobposting_data_from_a_convenia_portal(): void
    {
        Http::fake([
            'https://atomicsolutions.convagas.com.br/' => Http::response(<<<'HTML'
                <html>
                    <head>
                        <script type="application/ld+json">
                        {
                            "@context": "https://schema.org",
                            "@type": "JobPosting",
                            "title": "Desenvolvedor PHP Júnior",
                            "description": "Atuação remota no desenvolvimento de aplicações PHP e Laravel, criação de APIs REST, manutenção de sistemas e participação em revisões de código e testes automatizados.",
                            "datePosted": "2026-12-01T10:00:00Z",
                            "identifier": {"value": "atomic-123"},
                            "url": "https://atomicsolutions.convagas.com.br/vagas/atomic-123",
                            "jobLocation": {"address": {"addressCountry": {"name": "Brasil"}}},
                            "jobLocationType": "TELECOMMUTE",
                            "applicantLocationRequirements": {"@type": "Country", "name": "Brazil"}
                        }
                        </script>
                    </head>
                    <body><h1>Vagas abertas</h1></body>
                </html>
                HTML, 200
            ),
        ]);

        $source = new ConveniaSource(
            companyKey: 'atomic-solutions',
            companyName: 'Atomic Solutions',
            url: 'https://atomicsolutions.convagas.com.br/',
        );

        $vacancies = collect($source->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('Atomic Solutions', $vacancies[0]['company']);
        $this->assertSame('Desenvolvedor PHP Júnior', $vacancies[0]['title']);
        $this->assertSame('convenia-atomic-solutions:atomic-123', $vacancies[0]['external_id']);
        $this->assertSame('https://atomicsolutions.convagas.com.br/vagas/atomic-123', $vacancies[0]['application_url']);
        $this->assertSame('2026-12-01T10:00:00+00:00', $vacancies[0]['original_published_at']);
        $this->assertSame('Remoto', $vacancies[0]['work_model']);
    }
}
