<?php

namespace Tests\Feature;

use Tests\TestCase;

class HandsOnCareerPageTest extends TestCase
{
    public function test_hands_on_technology_official_career_page_is_registered(): void
    {
        $handsOn = config('vacancy_sources.own_career_pages.companies.hands-on');

        $this->assertSame('Hands On Tecnologia', $handsOn['name']);
        $this->assertSame('https://handson-ti.com.br/carreira', $handsOn['url']);

        $factory = app(\App\Services\VacancySourceFactory::class);

        $this->assertArrayHasKey('career-page:hands-on', $factory->all());
    }
}
