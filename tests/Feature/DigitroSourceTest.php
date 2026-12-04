<?php

namespace Tests\Feature;

use App\Services\VacancySourceFactory;
use App\Sources\DigitroSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DigitroSourceTest extends TestCase
{
    public function test_it_collects_official_digitro_vacancy_pages_with_original_publication_date(): void
    {
        $listingUrl = 'https://digitro.com/trabalhe-conosco/';
        $detailUrl = 'https://digitro.com/trabalhe-conosco/vagas/desenvolvedor-jr/';

        Http::fake([
            $listingUrl => Http::response('<html><body><a href="/trabalhe-conosco/vagas/desenvolvedor-jr/">Desenvolvedor JR | Desenvolvimento</a></body></html>'),
            $detailUrl => Http::response(<<<'HTML'
                <html><body><main>
                    <h1>Desenvolvedor JR | Desenvolvimento</h1>
                    <p>Sobre o desafio: Desenvolvimento de aplicações e serviços de software.</p>
                    <p>Horário e local de trabalho: Atuação 100% presencial na Dígitro, localizada no bairro Capoeiras, em Florianópolis/SC.</p>
                    <p>Data de Publicação: 01/12/2026</p>
                    <p>Última Atualização: 01/12/2026</p>
                </main></body></html>
                HTML),
        ]);

        $source = new DigitroSource();
        $vacancies = collect($source->fetch())->all();

        $this->assertSame('digitro-careers', $source->name());
        $this->assertCount(1, $vacancies);
        $this->assertSame('Dígitro Tecnologia', $vacancies[0]['company']);
        $this->assertSame('Desenvolvedor JR | Desenvolvimento', $vacancies[0]['title']);
        $this->assertSame('Florianópolis, SC, Brasil', $vacancies[0]['location']);
        $this->assertSame('Presencial', $vacancies[0]['work_model']);
        $this->assertSame('2026-12-01T00:00:00+00:00', $vacancies[0]['original_published_at']);
        $this->assertSame($detailUrl, $vacancies[0]['application_url']);
    }

    public function test_it_ignores_digitro_pages_without_original_publication_date(): void
    {
        $listingUrl = 'https://digitro.com/trabalhe-conosco/';
        $detailUrl = 'https://digitro.com/trabalhe-conosco/vagas/desenvolvedor-jr/';

        Http::fake([
            $listingUrl => Http::response('<a href="/trabalhe-conosco/vagas/desenvolvedor-jr/">Desenvolvedor JR</a>'),
            $detailUrl => Http::response('<html><body><main><h1>Desenvolvedor JR</h1><p>Desenvolvimento de software.</p></main></body></html>'),
        ]);

        $this->assertSame([], collect((new DigitroSource())->fetch())->all());
    }

    public function test_it_does_not_treat_talent_bank_pages_as_open_vacancies(): void
    {
        $listingUrl = 'https://digitro.com/trabalhe-conosco/';
        $detailUrl = 'https://digitro.com/trabalhe-conosco/vagas/oportunidade-para-pessoas-com-deficiencia/';

        Http::fake([
            $listingUrl => Http::response('<a href="/trabalhe-conosco/vagas/oportunidade-para-pessoas-com-deficiencia/">Banco de talentos | PCD</a>'),
            $detailUrl => Http::response('<html><body><main><h1>Banco de talentos | PCD</h1><p>Data de Publicação: 01/12/2026</p></main></body></html>'),
        ]);

        $this->assertSame([], collect((new DigitroSource())->fetch())->all());
    }

    public function test_digitro_is_registered_in_the_source_factory(): void
    {
        $source = app(VacancySourceFactory::class)->make('digitro-careers');
        $this->assertInstanceOf(DigitroSource::class, $source);
    }
}
