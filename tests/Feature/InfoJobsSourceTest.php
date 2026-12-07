<?php

namespace Tests\Feature;

use App\Services\VacancyLocationFilter;
use App\Services\VacancySourceFactory;
use App\Sources\InfoJobsSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InfoJobsSourceTest extends TestCase
{
    public function test_it_collects_it_vacancies_from_the_public_category_listing(): void
    {
        Http::fake([
            'www.infojobs.com.br/vagas-de-ti.aspx' => Http::response($this->listing(), 200),
        ]);

        $source = new InfoJobsSource(maxPages: 1, locationFilter: new VacancyLocationFilter());
        $vacancies = collect($source->fetch())->all();

        $this->assertCount(1, $vacancies);
        $this->assertSame('Assistente Suporte Técnico TI', $vacancies[0]['title']);
        $this->assertSame('RHADAR RECURSOS HUMANOS', $vacancies[0]['company']);
        $this->assertSame('Rio de Janeiro - RJ', $vacancies[0]['location']);
        $this->assertSame('Presencial', $vacancies[0]['work_model']);
        $this->assertSame('infojobs:12209701', $vacancies[0]['external_id']);
        $this->assertSame('https://www.infojobs.com.br/vaga-de-assistente-suporte-tecnico-ti-em-sao-paulo__12209701.aspx', $vacancies[0]['application_url']);
        $this->assertStringContainsString('R$ 3.000,00', $vacancies[0]['description']);
    }

    public function test_it_ignores_listings_without_a_verifiable_publication_date(): void
    {
        $html = str_replace('Hoje', 'Publicado recentemente', $this->listing());
        Http::fake([
            'www.infojobs.com.br/vagas-de-ti.aspx' => Http::response($html, 200),
        ]);

        $source = new InfoJobsSource(maxPages: 1);
        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_it_can_be_resolved_by_the_vacancy_source_factory(): void
    {
        config(['vacancy_sources.infojobs' => ['max_pages' => 1, 'max_jobs' => 20]]);
        $source = app(VacancySourceFactory::class)->make('infojobs');
        $this->assertInstanceOf(InfoJobsSource::class, $source);
    }

    private function listing(): string
    {
        return <<<'HTML'
<!doctype html>
<html><body><main>
    <article>
        <a href="/vaga-de-assistente-suporte-tecnico-ti-em-sao-paulo__12209701.aspx">Assistente Suporte Técnico TI</a>
        <span>Hoje</span>
        <a href="/empresas/rhadar-recursos-humanos">RHADAR RECURSOS HUMANOS</a>
        <span>Rio de Janeiro - RJ</span>
        <span>R$ 3.000,00</span>
        <span>Presencial</span>
        <p>Suporte técnico e manutenção de computadores.</p>
    </article>
</main></body></html>
HTML;
    }
}
