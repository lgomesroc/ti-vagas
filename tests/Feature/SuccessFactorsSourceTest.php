<?php

namespace Tests\Feature;

use App\Sources\SuccessFactorsSource;
use Tests\TestCase;

class SuccessFactorsSourceTest extends TestCase
{
    public function test_it_builds_a_stable_source_identifier(): void
    {
        $source = new SuccessFactorsSource(
            companyKey: 'example',
            companyName: 'Empresa Exemplo',
            url: 'https://careers.example.com',
        );

        $this->assertSame('successfactors-example', $source->name());
    }
    public function test_nestle_official_career_page_is_registered(): void
    {
        $nestle = config('vacancy_sources.successfactors.companies.nestle');

        $this->assertSame('Nestlé', $nestle['name']);
        $this->assertSame('https://jobdetails.nestle.com/browse', $nestle['url']);
    }

    public function test_mrs_logistica_official_career_page_is_registered(): void
    {
        $mrs = config('vacancy_sources.successfactors.companies.mrs-logistica');

        $this->assertSame('MRS Logística', $mrs['name']);
        $this->assertSame('https://carreiras.mrs.com.br/viewalljobs/', $mrs['url']);
    }

    public function test_gerdau_official_brazil_career_page_is_registered(): void
    {
        $gerdau = config('vacancy_sources.successfactors.companies.gerdau');

        $this->assertSame('Gerdau', $gerdau['name']);
        $this->assertSame('https://jobs.gerdau.com/viewalljobs/?locale=pt_BR', $gerdau['url']);
    }

    public function test_cpfl_and_taesa_are_registered(): void
    {
        $companies = config('vacancy_sources.successfactors.companies');

        $this->assertSame('CPFL Energia', $companies['cpfl']['name']);
        $this->assertSame('https://vagas.cpfl.com.br/viewalljobs/', $companies['cpfl']['url']);
        $this->assertSame('TAESA', $companies['taesa']['name']);
        $this->assertSame('https://vagas.taesa.com.br/search/', $companies['taesa']['url']);
        $this->assertSame('Capgemini', $companies['capgemini-br']['name']);
        $this->assertSame('https://jobs.capgemini.com/viewalljobs/', $companies['capgemini-br']['url']);
    }
    public function test_volvo_group_official_career_page_is_registered(): void
    {
        $volvo = config('vacancy_sources.successfactors.companies.volvo-group');

        $this->assertSame('Volvo Group', $volvo['name']);
        $this->assertSame('https://jobs.volvogroup.com/?locale=pt_BR', $volvo['url']);
    }

    public function test_fujitsu_official_career_page_is_registered(): void
    {
        $fujitsu = config('vacancy_sources.successfactors.companies.fujitsu');

        $this->assertSame('Fujitsu', $fujitsu['name']);
        $this->assertSame('https://www.jobs.global.fujitsu.com/viewalljobs/?locale=en_US', $fujitsu['url']);
    }

    public function test_iss_brasil_is_registered_in_successfactors(): void
    {
        $company = config('vacancy_sources.successfactors.companies.iss-brasil');

        $this->assertSame('ISS Brasil', $company['name']);
        $this->assertSame('https://jobs.issworld.com/', $company['url']);
    }

    public function test_wipro_official_career_page_is_registered_in_successfactors(): void
    {
        $wipro = config('vacancy_sources.successfactors.companies.wipro');

        $this->assertSame('Wipro', $wipro['name']);
        $this->assertSame('https://careers.wipro.com/viewalljobs/?locale=pt_BR', $wipro['url']);
    }
}
