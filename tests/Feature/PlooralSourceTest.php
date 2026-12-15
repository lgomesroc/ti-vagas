<?php

namespace Tests\Feature;

use App\Sources\PlooralSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PlooralSourceTest extends TestCase
{
    public function test_it_returns_an_empty_result_when_the_public_positions_feed_is_empty(): void
    {
        Http::fake([
            'https://api.enlizt.com/v1/public/feed/example/positions*' => Http::response([], 200),
        ]);

        $source = new PlooralSource(
            companyKey: 'example',
            companyName: 'Empresa Exemplo',
            subdomain: 'example',
        );

        $this->assertSame('plooral-example', $source->name());
        $this->assertSame([], collect($source->fetch())->all());
    }
    public function test_it_registers_betha_sistemas_in_the_public_plooral_source(): void
    {
        $company = config('vacancy_sources.plooral.companies.betha');

        $this->assertSame([
            'name' => 'Betha Sistemas',
            'subdomain' => 'betha',
        ], $company);
    }


    public function test_it_registers_exact_sales_in_the_public_plooral_source(): void
    {
        $company = config('vacancy_sources.plooral.companies.exact-sales');

        $this->assertSame([
            'name' => 'Exact Sales',
            'subdomain' => 'exactsales',
        ], $company);
    }


    public function test_it_registers_altoqi_in_the_public_plooral_source(): void
    {
        $company = config('vacancy_sources.plooral.companies.altoqi');

        $this->assertSame([
            'name' => 'AltoQi',
            'subdomain' => 'grupoaltoqi',
        ], $company);
    }

}
