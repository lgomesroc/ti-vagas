<?php

namespace Tests\Feature;

use App\Sources\TalentbrandSource;
use Tests\TestCase;

class TalentbrandSourceTest extends TestCase
{
    public function test_it_builds_a_stable_source_identifier(): void
    {
        $source = new TalentbrandSource(
            companyKey: 'example',
            companyName: 'Empresa Exemplo',
            url: 'https://careers.example.com',
        );

        $this->assertSame('talentbrand-talentbrand-example', $source->name());
    }

    public function test_livemode_official_talentbrand_portal_is_registered(): void
    {
        $company = config('vacancy_sources.talentbrand.companies.livemode');

        $this->assertSame('LiveMode', $company['name']);
        $this->assertSame('https://people.talentbrand.com.br/livemode', $company['url']);

        $fragment = require dirname(__DIR__, 2) . '/config/vacancy_source_fragments/talentbrand.php';
        $this->assertSame($company, $fragment['talentbrand']['companies']['livemode']);

        $factory = app(\\App\\Services\\VacancySourceFactory::class);
        $this->assertArrayHasKey('talentbrand-talentbrand-livemode', $factory->all());
    }

}
