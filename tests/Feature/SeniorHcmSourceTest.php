<?php

namespace Tests\Feature;

use App\Services\VacancySourceFactory;
use Tests\TestCase;

class SeniorHcmSourceTest extends TestCase
{
    public function test_bahia_is_registered_under_the_senior_hcm_ats(): void
    {
        $company = config('vacancy_sources.senior_hcm.companies.esporte-clube-bahia');

        $this->assertSame('Esporte Clube Bahia SAF', $company['name']);
        $this->assertSame(
            'https://platform.senior.com.br/hcmrs/hcm/curriculo/?tenant=esporteclubebahiacombr&tenantdomain=esporteclubebahia.com.br#!/vacancies/list',
            $company['url']
        );

        $sources = app(VacancySourceFactory::class)->all();

        $this->assertArrayHasKey('senior-hcm:esporte-clube-bahia', $sources);
        $this->assertArrayNotHasKey('career-page:esporte-clube-bahia', $sources);
    }
}
