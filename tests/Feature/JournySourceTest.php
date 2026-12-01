<?php

namespace Tests\Feature;

use App\Services\VacancySourceFactory;
use App\Sources\JournySource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class JournySourceTest extends TestCase
{
    public function test_journy_source_is_registered_with_onebrain_and_outforce(): void
    {
        $source = app(VacancySourceFactory::class)->make('journy');

        $this->assertInstanceOf(JournySource::class, $source);
        $this->assertSame('journy', $source->name());
    }

    public function test_it_collects_a_vacancy_and_identifies_the_contracting_company(): void
    {
        $base = 'https://www.journy.com.br/carreiras';
        $id = '1f6942fa-5180-4f20-8e52-3c065164b079';
        $detail = $base . '/' . $id;

        Http::fake([
            $base => Http::response('<html><body><a href="/carreiras/' . $id . '">Backend Júnior</a></body></html>', 200),
            $detail => Http::response(<<<'HTML'
                <html><head><meta property="article:published_time" content="2026-11-20T10:00:00Z"></head>
                <body><main>
                    <img alt="ONEBRAIN SOLUCOES EM TECNOLOGIA LTDA">
                    <h1>Desenvolvedor Backend Júnior</h1>
                    <p>Sobre a contratante</p>
                    <p>A Onebrain atua há mais de 20 anos conectando profissionais de tecnologia às empresas.</p>
                    <p>Sobre a vaga</p>
                    <p>Atuação com PHP, APIs REST, Laravel e PostgreSQL em ambiente de desenvolvimento de software.</p>
                    <p>Trabalho remoto no Brasil.</p>
                    <p>Local Remoto</p>
                </main></body></html>
                HTML, 200),
        ]);

        $source = new JournySource(
            companies: [
                'onebrain' => ['name' => 'Onebrain'],
                'outforce' => ['name' => 'Outforce'],
            ],
            maxPages: 1,
            requestDelayMs: 0,
        );

        $vacancies = collect($source->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('Onebrain', $vacancies[0]['company']);
        $this->assertSame('journy:onebrain:' . $id, $vacancies[0]['external_id']);
        $this->assertSame($detail, $vacancies[0]['application_url']);
        $this->assertSame('Remoto', $vacancies[0]['work_model']);
    }
}
