<?php

namespace Tests\\Feature;

use App\\Services\\VacancySourceFactory;
use App\\Sources\\TagguiRhSource;
use Illuminate\\Support\\Facades\\Http;
use Tests\\TestCase;

class TagguiRhSourceTest extends TestCase
{
    public function test_it_collects_and_normalizes_a_tagguirh_vacancy(): void
    {
        Http::fake([
            'https://vagas.tagguirh.com.br/grupoinlog' => Http::response(<<<'HTML'
                <html><body>
                    <a href="/visualizar-vaga/grupoinlog/2648">Assistente de Suporte de Atendimento</a>
                </body></html>
                HTML, 200
            ),
            'https://vagas.tagguirh.com.br/visualizar-vaga/grupoinlog/2648' => Http::response(<<<'HTML'
                <html><body>
                    <h1>Assistente de Suporte de Atendimento</h1>
                    <p>Inlog</p>
                    <p>Publicada em 05 de novembro de 2026</p>
                    <p>Remoto CLT Assistente 1 vaga</p>
                    <h2>Sobre a vaga</h2>
                    <p>Estamos em busca de uma pessoa para atuar no suporte operacional e atendimento técnico aos clientes da Inlog.</p>
                    <p>Será responsável por organizar solicitações, acompanhar chamados, apoiar a equipe técnica e garantir a qualidade do atendimento prestado.</p>
                    <h2>Benefícios</h2>
                    <p>Plano de saúde e vale alimentação.</p>
                    <a href="/candidatar/grupoinlog/2648">Candidatar-se</a>
                </body></html>
                HTML, 200
            ),
        ]);

        $source = new TagguiRhSource('grupoinlog', 'Inlog', 'https://vagas.tagguirh.com.br/grupoinlog');
        $vacancies = collect($source->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('Assistente de Suporte de Atendimento', $vacancies->first()['title']);
        $this->assertSame('Inlog', $vacancies->first()['company']);
        $this->assertSame('Remoto', $vacancies->first()['work_model']);
        $this->assertSame('Remoto, Brasil', $vacancies->first()['location']);
        $this->assertSame('CLT', $vacancies->first()['employment_type']);
        $this->assertSame('https://vagas.tagguirh.com.br/candidatar/grupoinlog/2648', $vacancies->first()['application_url']);
        $this->assertSame('2026-11-05T00:00:00+00:00', $vacancies->first()['original_published_at']);
        $this->assertSame('tagguirh:grupoinlog:2648', $vacancies->first()['external_id']);
    }

    public function test_it_ignores_tagguirh_pages_without_original_publication_date(): void
    {
        Http::fake([
            'https://vagas.tagguirh.com.br/grupoinlog' => Http::response(
                '<html><body><a href="/visualizar-vaga/grupoinlog/99">Vaga</a></body></html>',
                200
            ),
            'https://vagas.tagguirh.com.br/visualizar-vaga/grupoinlog/99' => Http::response(
                '<html><body><h1>Desenvolvedor PHP Júnior</h1><p>Sobre a vaga</p><p>Atuação com PHP, Laravel, APIs REST e banco de dados. Desenvolvimento, testes e manutenção de sistemas.</p></body></html>',
                200
            ),
        ]);

        $source = new TagguiRhSource('grupoinlog', 'Inlog', 'https://vagas.tagguirh.com.br/grupoinlog');

        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_it_registers_inlog_and_nexxera_sources_in_factory(): void
    {
        $factory = app(VacancySourceFactory::class);
        $sources = $factory->all();

        $this->assertArrayHasKey('tagguirh:grupoinlog', $sources);
        $this->assertArrayHasKey('tagguirh:nexxera', $sources);
        $this->assertInstanceOf(TagguiRhSource::class, $sources['tagguirh:grupoinlog']);
        $this->assertInstanceOf(TagguiRhSource::class, $sources['tagguirh:nexxera']);
    }
}
