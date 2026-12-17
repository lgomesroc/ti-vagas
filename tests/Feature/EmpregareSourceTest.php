<?php

namespace Tests\Feature;

use App\Services\VacancySourceFactory;
use App\Sources\EmpregareSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EmpregareSourceTest extends TestCase
{
    public function test_it_collects_a_technology_vacancy_from_the_public_empregare_api(): void
    {
        $apiUrl = 'https://sicoob.empregare.com/api/pt-br/vagas/buscar-novo';
        $detailUrl = 'https://sicoob.empregare.com/pt-br/vaga-desenvolvedor-php-junior_1001';

        Http::fake(function ($request) use ($apiUrl, $detailUrl) {
            if ($request->url() === $apiUrl . '?Pagina=1&ItensPagina=50&Ordenacao=0') {
                return Http::response([
                    'sucesso' => true,
                    'model' => [
                        'totalPaginas' => 1,
                        'dados' => [[
                            'id' => 1001,
                            'url' => '/pt-br/vaga-desenvolvedor-php-junior_1001',
                            'titulo' => 'Desenvolvedor PHP Júnior',
                            'dataCadastro' => '2026-12-10T12:00:00-03:00',
                            'empresa' => 'Centro Cooperativo Sicoob',
                            'cidades' => ['Rio de Janeiro · RJ'],
                            'trabalhoRemotoTexto' => 'Híbrido',
                            'trabalhoRemoto' => false,
                            'regimeTexto' => 'CLT',
                            'salario' => null,
                        ]],
                    ],
                ]);
            }

            if ($request->url() === $detailUrl) {
                return Http::response(
                    '<html><body><main><h1>Desenvolvedor PHP Júnior</h1>'
                    . '<h2>Descrição e responsabilidades</h2>'
                    . '<p>Desenvolver e manter aplicações em PHP e Laravel.</p>'
                    . '<ul><li>Conhecimento em banco de dados.</li></ul>'
                    . '</main></body></html>'
                );
            }

            return Http::response('Unexpected URL: ' . $request->url(), 500);
        });

        $source = new EmpregareSource(
            companyKey: 'sicoob',
            companyName: 'Centro Cooperativo Sicoob',
            baseUrl: 'https://sicoob.empregare.com',
            maxPages: 1,
        );

        $vacancies = collect($source->fetch())->all();

        $this->assertCount(1, $vacancies);
        $this->assertSame('Centro Cooperativo Sicoob', $vacancies[0]['company']);
        $this->assertSame('Desenvolvedor PHP Júnior', $vacancies[0]['title']);
        $this->assertSame('empregare:sicoob:1001', $vacancies[0]['external_id']);
        $this->assertSame($detailUrl, $vacancies[0]['application_url']);
        $this->assertSame('Híbrido', $vacancies[0]['work_model']);
        $this->assertSame('Tempo integral', $vacancies[0]['employment_type']);
        $this->assertStringContainsString('PHP e Laravel', $vacancies[0]['description']);
        $this->assertStringContainsString('Brasil', $vacancies[0]['location']);
    }

    public function test_it_stops_when_the_public_listing_has_no_jobs(): void
    {
        Http::fake([
            'sicoob.empregare.com/api/pt-br/vagas/buscar-novo*' => Http::response([
                'sucesso' => true,
                'model' => [
                    'totalPaginas' => 0,
                    'dados' => [],
                ],
            ]),
        ]);

        $source = new EmpregareSource(
            companyKey: 'sicoob',
            companyName: 'Centro Cooperativo Sicoob',
            baseUrl: 'https://sicoob.empregare.com',
            maxPages: 1,
        );

        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_factory_registers_the_sicoob_empregare_source(): void
    {
        $sources = app(VacancySourceFactory::class)->all();

        $this->assertArrayHasKey('empregare:sicoob', $sources);
        $this->assertInstanceOf(EmpregareSource::class, $sources['empregare:sicoob']);
    }
}
