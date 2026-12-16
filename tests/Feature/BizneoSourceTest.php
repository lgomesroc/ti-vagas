<?php

namespace Tests\Feature;

use App\Services\VacancySourceFactory;
use App\Sources\BizneoSource;
use Tests\TestCase;

class BizneoSourceTest extends TestCase
{
    public function test_it_builds_a_stable_source_identifier(): void
    {
        $source = new BizneoSource(
            companyKey: 'example',
            companyName: 'Empresa Exemplo',
            url: 'https://careers.example.com',
        );

        $this->assertSame('bizneo-bizneo-example', $source->name());
    }

    public function test_asc_brazil_is_registered_in_bizneo_and_factory(): void
    {
        $ascBrazil = config('vacancy_sources.bizneo.companies.asc-brazil');

        $this->assertSame('ASC Brazil', $ascBrazil['name']);
        $this->assertSame('https://vagas.ascbrazil.com.br/jobs', $ascBrazil['url']);

        $factory = app(VacancySourceFactory::class);
        $this->assertArrayHasKey('bizneo-bizneo-asc-brazil', $factory->all());
    }
}
