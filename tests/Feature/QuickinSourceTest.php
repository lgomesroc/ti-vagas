<?php

namespace Tests\Feature;

use App\Sources\QuickinSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class QuickinSourceTest extends TestCase
{
    public function test_it_returns_an_empty_result_when_the_public_jobs_endpoint_is_empty(): void
    {
        Http::fake([
            'https://careers.example.com' => Http::response(
                '<html><body><div data-account-id="0123456789abcdef01234567"></div></body></html>',
                200
            ),
            'https://api.quickin.io/public/0123456789abcdef01234567/jobs*' => Http::response([], 200),
        ]);

        $source = new QuickinSource(
            companyKey: 'example',
            companyName: 'Empresa Exemplo',
            url: 'https://careers.example.com',
        );

        $this->assertSame('quickin-example', $source->name());
        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_it_registers_ipm_sistemas_in_the_quickin_source(): void
    {
        $company = config('vacancy_sources.quickin.companies.ipm');

        $this->assertSame('IPM Sistemas', $company['name']);
        $this->assertSame('https://jobs.quickin.io/ipm/jobs', $company['url']);
    }

    public function test_it_registers_koin_evt_starta_and_infox_in_the_quickin_source(): void
    {
        $companies = [
            'koin' => ['Koin', 'https://jobs.quickin.io/koin/jobs'],
            'evtit' => ['EVT', 'https://jobs.quickin.io/evtit/jobs'],
            'starta' => ['Starta', 'https://jobs.quickin.io/starta/jobs'],
            'infox' => ['Infox Tecnologia', 'https://jobs.quickin.io/infox/jobs'],
            'globalti' => ['Global TI', 'https://jobs.quickin.io/globalti/jobs'],
            'tec2cloud' => ['Tec2Cloud', 'https://jobs.quickin.io/tec2cloud/jobs'],
            'indt' => ['INDT INNOVATION & TECH SERVICES', 'https://jobs.quickin.io/indt/jobs'],
            'pantheon' => ['Pantheon Inc.', 'https://jobs.quickin.io/pantheon/jobs/'],
            'grupocriatto' => ['Grupo Criatto', 'https://jobs.quickin.io/grupocriatto/jobs'],
            'nimbi' => ['Nimbi', 'https://jobs.quickin.io/nimbi/jobs'],
            'elaw' => ['Elaw', 'https://jobs.quickin.io/elaw/jobs'],
        ];

        foreach ($companies as $slug => [$name, $url]) {
            $company = config("vacancy_sources.quickin.companies.{$slug}");

            $this->assertSame($name, $company['name']);
            $this->assertSame($url, $company['url']);
        }
    }

    public function test_banco_bari_is_registered_in_quickin(): void
    {
        $company = config('vacancy_sources.quickin.companies.bancobari');

        $this->assertSame('Banco Bari', $company['name']);
        $this->assertSame('https://jobs.quickin.io/bancobari/jobs', $company['url']);
    }
    public function test_reply_is_registered_in_quickin(): void
    {
        $company = config('vacancy_sources.quickin.companies.reply');

        $this->assertSame('Reply', $company['name']);
        $this->assertSame('https://jobs.quickin.io/reply/jobs', $company['url']);
    }

    public function test_computecnica_and_igma_are_registered_in_quickin(): void
    {
        $expected = [
            'computecnica' => [
                'name' => 'Computécnica Tecnologia',
                'url' => 'https://jobs.quickin.io/computecnica/jobs',
            ],
            'igma' => [
                'name' => 'Igma',
                'url' => 'https://jobs.quickin.io/igma/jobs',
            ],
        ];

        foreach ($expected as $slug => $company) {
            $configured = config("vacancy_sources.quickin.companies.{$slug}");
            $this->assertSame($company['name'], $configured['name']);
            $this->assertSame($company['url'], $configured['url']);
        }
    }

    public function test_pontaltech_is_registered_in_quickin(): void
    {
        $company = config('vacancy_sources.quickin.companies.pontaltech');

        $this->assertSame('Pontaltech', $company['name']);
        $this->assertSame('https://jobs.quickin.io/pontaltech/jobs', $company['url']);
    }

}
