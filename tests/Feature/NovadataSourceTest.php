<?php

namespace Tests\Feature;

use App\Services\VacancySourceFactory;
use App\Sources\NovadataSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NovadataSourceTest extends TestCase
{
    public function test_it_collects_recent_novadata_vacancies_from_the_conecta_portal(): void
    {
        $publishedAt = now('UTC')->subDays(20)->startOfDay();
        $publishedLabel = $this->portugueseDateLabel($publishedAt);
        $listingUrl = 'https://conecta.novadata.com.br/';
        $detailUrl = 'https://conecta.novadata.com.br/vagas/dev-back-jr-django';

        Http::fake([
            $listingUrl => Http::response(<<<HTML
                <html><body>
                    <article class="vacancy-card">
                        <h2>Desenvolvedor(a) Django Backend - Junior</h2>
                        <p>Candidatura Aberta</p>
                        <p>Publicado em: {$publishedLabel}</p>
                        <span>Home Office</span>
                        <span>PJ</span>
                        <a href="/vagas/dev-back-jr-django">Ver detalhes e candidatar-se</a>
                    </article>
                </body></html>
                HTML, 200),
            $detailUrl => Http::response(<<<'HTML'
                <html><body>
                    <main>
                        <h1>Desenvolvedor(a) Django Backend - Junior</h1>
                        <div class="tags"><span>Home Office</span><span>PJ</span></div>
                        <section>
                            <h2>Sobre a vaga</h2>
                            <p>O profissional vai desenvolver e manter aplicações web com Python e Django, participando de projetos reais com acompanhamento técnico próximo.</p>
                            <h2>Responsabilidades</h2>
                            <ul>
                                <li>Desenvolver APIs RESTful com Django Rest Framework.</li>
                                <li>Trabalhar com bancos relacionais como PostgreSQL e MySQL.</li>
                                <li>Integrar serviços de terceiros e manter documentação técnica.</li>
                            </ul>
                            <h2>Requisitos</h2>
                            <p>Conhecimento de Python, Django, APIs RESTful, Git e lógica de programação.</p>
                        </section>
                    </main>
                </body></html>
                HTML, 200),
        ]);

        $sources = app(VacancySourceFactory::class)->all();

        $this->assertArrayHasKey('novadata-conecta', $sources);
        $this->assertInstanceOf(NovadataSource::class, $sources['novadata-conecta']);

        $vacancies = collect($sources['novadata-conecta']->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('Desenvolvedor(a) Django Backend - Junior', $vacancies[0]['title']);
        $this->assertSame('Novadata', $vacancies[0]['company']);
        $this->assertSame('novadata-conecta:dev-back-jr-django', $vacancies[0]['external_id']);
        $this->assertSame('Brasil (remoto)', $vacancies[0]['location']);
        $this->assertSame('Remoto', $vacancies[0]['work_model']);
        $this->assertSame('PJ', $vacancies[0]['employment_type']);
        $this->assertSame($detailUrl, $vacancies[0]['application_url']);
        $this->assertSame($publishedAt->toIso8601String(), $vacancies[0]['original_published_at']);
        $this->assertStringContainsString('Django Rest Framework', $vacancies[0]['description']);

        Http::assertSentCount(2);
        Http::assertSent(fn ($request) => $request->url() === $detailUrl);
    }

    public function test_it_does_not_request_details_for_vacancies_older_than_sixty_days(): void
    {
        $oldLabel = $this->portugueseDateLabel(now('UTC')->subDays(75));
        $listingUrl = 'https://conecta.novadata.com.br/';

        Http::fake([
            $listingUrl => Http::response(<<<HTML
                <html><body>
                    <article>
                        <h2>Desenvolvedor(a) Django Backend - Junior</h2>
                        <p>Candidatura Aberta</p>
                        <p>Publicado em: {$oldLabel}</p>
                        <a href="/vagas/dev-back-jr-django">Ver detalhes e candidatar-se</a>
                    </article>
                </body></html>
                HTML, 200),
        ]);

        $source = app(VacancySourceFactory::class)->all()['novadata-conecta'];

        $this->assertSame([], collect($source->fetch())->all());
        Http::assertSentCount(1);
        Http::assertNotSent(fn ($request) => str_contains($request->url(), '/vagas/dev-back-jr-django'));
    }

    public function test_it_ignores_closed_novadata_applications(): void
    {
        $publishedLabel = $this->portugueseDateLabel(now('UTC')->subDays(10));
        $listingUrl = 'https://conecta.novadata.com.br/';

        Http::fake([
            $listingUrl => Http::response(<<<HTML
                <html><body>
                    <article>
                        <h2>Desenvolvedor(a) Django Backend - Junior</h2>
                        <p>Candidatura Encerrada</p>
                        <p>Publicado em: {$publishedLabel}</p>
                        <a href="/vagas/dev-back-jr-django">Ver detalhes</a>
                    </article>
                </body></html>
                HTML, 200),
        ]);

        $source = app(VacancySourceFactory::class)->all()['novadata-conecta'];

        $this->assertSame([], collect($source->fetch())->all());
        Http::assertSentCount(1);
    }

    private function portugueseDateLabel(\DateTimeInterface $date): string
    {
        $months = [
            1 => 'Jan', 2 => 'Fev', 3 => 'Mar', 4 => 'Abr',
            5 => 'Mai', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
            9 => 'Set', 10 => 'Out', 11 => 'Nov', 12 => 'Dez',
        ];

        return $date->format('d') . ' ' . $months[(int) $date->format('n')];
    }
}
