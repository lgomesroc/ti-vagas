<?php

namespace Tests\Feature;

use App\Sources\TotvsAtsSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TotvsAtsSourceTest extends TestCase
{
    public function test_it_registers_sesatech_career_portal_in_totvs_ats(): void
    {
        $company = config('vacancy_sources.totvs_ats.companies.sesatech');

        $this->assertSame('Sesatech', $company['name']);
        $this->assertSame(
            'https://atracaodetalentos.totvs.app/sesatechcarreiras',
            $company['url']
        );
    }

    public function test_it_registers_santos_futebol_clube_in_totvs_ats(): void
    {
        $company = config('vacancy_sources.totvs_ats.companies.santos-fc');

        $this->assertSame('Santos Futebol Clube', $company['name']);
        $this->assertSame(
            'https://atracaodetalentos.totvs.app/santosfc',
            $company['url']
        );
    }

    public function test_it_registers_linx_career_portal_in_totvs_ats(): void
    {
        $company = config('vacancy_sources.totvs_ats.companies.carreiratotvslinx');

        $this->assertSame('Linx', $company['name']);
        $this->assertSame(
            'https://atracaodetalentos.totvs.app/carreiratotvslinx/extended',
            $company['url']
        );
    }

    public function test_it_registers_nava_career_portal_in_totvs_ats(): void
    {
        $company = config('vacancy_sources.totvs_ats.companies.nava');

        $this->assertSame('Nava | Tech for Business', $company['name']);
        $this->assertSame(
            'https://atracaodetalentos.totvs.app/carreira/extended',
            $company['url']
        );
    }

    public function test_it_registers_ecomex_nsi_career_portal_in_totvs_ats(): void
    {
        $company = config('vacancy_sources.totvs_ats.companies.nsi-ecomex');

        $this->assertSame('eCOMEX (New Soft Intelligence)', $company['name']);
        $this->assertSame(
            'https://atracaodetalentos.totvs.app/vagasecomex',
            $company['url']
        );
    }

    public function test_it_returns_no_vacancies_when_the_listing_has_no_cards(): void
    {
        Http::fake([
            'careers.example.com/*' => Http::response(
                '<html><body><main><p>Nenhuma oportunidade encontrada.</p></main></body></html>'
            ),
        ]);

        $source = new TotvsAtsSource(
            companyKey: 'empresa-teste',
            companyName: 'Empresa Teste',
            url: 'https://careers.example.com/vagas',
        );

        $this->assertSame('totvs_ats:empresa-teste', $source->name());
        $this->assertSame([], collect($source->fetch())->all());

        Http::assertSentCount(1);
    }
}
