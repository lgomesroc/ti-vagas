<?php

namespace Tests\Feature;

use App\Services\VacancySourceFactory;
use App\Sources\EmpregosComBrSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EmpregosComBrSourceTest extends TestCase
{
    public function test_it_collects_public_it_vacancies_and_keeps_the_original_application_link(): void
    {
        Http::fake([
            'www.empregos.com.br/vagas/area/informaticati-e-internet' => Http::response($this->listing(), 200),
            'www.empregos.com.br/vaga/123/desenvolvedor-php-junior' => Http::response($this->detail(), 200),
        ]);

        $source = new EmpregosComBrSource(maxPages: 1);
        $vacancies = iterator_to_array($source->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('Desenvolvedor PHP Júnior', $vacancies[0]['title']);
        $this->assertSame('Empresa de Tecnologia', $vacancies[0]['company']);
        $this->assertSame('Remoto', $vacancies[0]['work_model']);
        $this->assertSame('https://empresa.example/carreiras/123', $vacancies[0]['application_url']);
        $this->assertSame('empregos-com-br:123', $vacancies[0]['external_id']);
        $this->assertSame('2026-12-06T10:00:00+00:00', $vacancies[0]['original_published_at']);
    }

    public function test_it_ignores_vacancies_without_a_verifiable_publication_date(): void
    {
        $detail = str_replace(
            '<meta itemprop="datePosted" content="2026-12-06T10:00:00+00:00">',
            '',
            $this->detail()
        );

        Http::fake([
            'www.empregos.com.br/vagas/area/informaticati-e-internet' => Http::response($this->listing(), 200),
            'www.empregos.com.br/vaga/123/desenvolvedor-php-junior' => Http::response($detail, 200),
        ]);

        $source = new EmpregosComBrSource(maxPages: 1);
        $this->assertCount(0, iterator_to_array($source->fetch()));
    }

    public function test_it_can_be_resolved_by_the_vacancy_source_factory(): void
    {
        config([
            'vacancy_sources.empregos_com_br' => [
                'max_pages' => 2,
                'max_jobs' => 40,
            ],
        ]);

        $source = app(VacancySourceFactory::class)->make('empregos-com-br');

        $this->assertInstanceOf(EmpregosComBrSource::class, $source);
        $this->assertSame('empregos-com-br', $source->name());
    }

    private function listing(): string
    {
        return <<<'HTML'
<!doctype html>
<html><body>
    <a href="/vaga/123/desenvolvedor-php-junior">Mais detalhes</a>
</body></html>
HTML;
    }

    private function detail(): string
    {
        return <<<'HTML'
<!doctype html>
<html><head>
    <meta itemprop="datePosted" content="2026-12-06T10:00:00+00:00">
</head><body>
    <main>
        <h1>Desenvolvedor PHP Júnior</h1>
        <h2>Localidade</h2><h3>Brasil</h3>
        <h2>Tipo de vaga</h2><h3>Remoto</h3>
        <h2>Remuneração</h2><h3>R$ 4.000,00</h3>
        <h2>Descrição da vaga</h2>
        <p>Desenvolvimento de APIs com PHP e Laravel. Requisitos: PHP, Laravel e SQL.</p>
        <h2>Sobre a empresa</h2><h3>Empresa de Tecnologia</h3>
        <a href="https://empresa.example/carreiras/123">Candidatar-se</a>
    </main>
</body></html>
HTML;
    }
}
