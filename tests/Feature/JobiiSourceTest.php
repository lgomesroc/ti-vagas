<?php

namespace Tests\Feature;

use App\Sources\JobiiSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class JobiiSourceTest extends TestCase
{
    public function test_it_collects_a_jobii_vacancy_with_a_verified_original_publication_date(): void
    {
        Http::fake([
            'https://vagas.jobii.com.br/vagas' => Http::response(
                '<html><body><a href="/vagas/2543">Desenvolvedor Backend</a></body></html>',
                200
            ),
            'https://vagas.jobii.com.br/vagas/2543' => Http::response(
                '<html><head><script type="application/ld+json">' . json_encode([
                    '@context' => 'https://schema.org',
                    '@type' => 'JobPosting',
                    'title' => 'Desenvolvedor Backend',
                    'description' => '<p>Atuação com desenvolvimento de software e APIs.</p>',
                    'datePosted' => '2026-12-10',
                    'identifier' => ['value' => '2543'],
                    'url' => 'https://vagas.jobii.com.br/vagas/2543',
                    'jobLocationType' => 'TELECOMMUTE',
                    'jobLocation' => [
                        'address' => ['addressCountry' => 'BR'],
                    ],
                    'hiringOrganization' => ['name' => 'South System'],
                ]) . '</script></head><body></body></html>',
                200
            ),
        ]);

        $source = new JobiiSource(
            companyKey: 'south-system',
            companyName: 'South System',
            listingUrl: 'https://vagas.jobii.com.br/vagas',
        );

        $vacancies = collect($source->fetch());

        $this->assertSame('jobii:south-system', $source->name());
        $this->assertCount(1, $vacancies);
        $this->assertSame('Desenvolvedor Backend', $vacancies->first()['title']);
        $this->assertSame('South System', $vacancies->first()['company']);
        $this->assertSame('Remoto', $vacancies->first()['work_model']);
        $this->assertSame('Brasil', $vacancies->first()['location']);
        $this->assertSame('2026-12-10T00:00:00+00:00', $vacancies->first()['original_published_at']);
    }

    public function test_it_ignores_jobii_vacancies_without_an_original_publication_date(): void
    {
        Http::fake([
            'https://vagas.jobii.com.br/vagas' => Http::response(
                '<a href="/vagas/2543">Desenvolvedor Backend</a>',
                200
            ),
            'https://vagas.jobii.com.br/vagas/2543' => Http::response(
                '<script type="application/ld+json">' . json_encode([
                    '@type' => 'JobPosting',
                    'title' => 'Desenvolvedor Backend',
                    'description' => 'Descrição suficientemente longa para representar uma oportunidade de tecnologia.',
                ]) . '</script>',
                200
            ),
        ]);

        $source = new JobiiSource(
            companyKey: 'south-system',
            companyName: 'South System',
            listingUrl: 'https://vagas.jobii.com.br/vagas',
        );

        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_it_returns_an_empty_result_when_the_listing_has_no_job_links(): void
    {
        Http::fake([
            'https://vagas.jobii.com.br/vagas' => Http::response('<html><body>Sem vagas</body></html>', 200),
        ]);

        $source = new JobiiSource(
            companyKey: 'south-system',
            companyName: 'South System',
            listingUrl: 'https://vagas.jobii.com.br/vagas',
        );

        $this->assertSame([], collect($source->fetch())->all());
    }
}
