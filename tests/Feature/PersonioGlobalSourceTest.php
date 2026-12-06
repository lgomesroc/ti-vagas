<?php

namespace Tests\Feature;

use App\Services\VacancyLocationFilter;
use App\Services\VacancySourceFactory;
use App\Sources\PersonioGlobalSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PersonioGlobalSourceTest extends TestCase
{
    private const FEED_URL = 'https://example.jobs.personio.de/xml?language=pt';

    public function test_it_imports_a_brazilian_job_from_the_public_personio_xml_feed(): void
    {
        Http::fake([
            self::FEED_URL => Http::response($this->feed(), 200, [
                'Content-Type' => 'application/xml',
            ]),
        ]);

        $source = new PersonioGlobalSource(
            companies: [
                'example' => ['name' => 'Empresa Exemplo'],
            ],
            locationFilter: new VacancyLocationFilter(),
        );

        $vacancies = $source->fetch();

        $this->assertSame('personio-global', $source->name());
        $this->assertCount(1, $vacancies);
        $this->assertSame('Desenvolvedor PHP Júnior', $vacancies[0]['title']);
        $this->assertSame('Empresa Exemplo', $vacancies[0]['company']);
        $this->assertSame('Rio de Janeiro, Brasil', $vacancies[0]['location']);
        $this->assertSame('Remoto', $vacancies[0]['work_model']);
        $this->assertSame('Efetivo / Tempo integral', $vacancies[0]['employment_type']);
        $this->assertSame(
            'https://example.jobs.personio.de/job/12345',
            $vacancies[0]['application_url']
        );
        $this->assertSame('example:12345', $vacancies[0]['external_id']);
        $this->assertSame(
            '2026-12-04T10:30:00+00:00',
            $vacancies[0]['original_published_at']
        );
        $this->assertStringContainsString('Júnior / entrada', $vacancies[0]['description']);
        Http::assertSentCount(1);
    }

    public function test_it_discards_jobs_without_personio_creation_date(): void
    {
        Http::fake([
            self::FEED_URL => Http::response($this->feed(createdAt: ''), 200),
        ]);

        $source = new PersonioGlobalSource([
            'example' => ['name' => 'Empresa Exemplo'],
        ]);

        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_it_discards_jobs_outside_brazil(): void
    {
        Http::fake([
            self::FEED_URL => Http::response(
                $this->feed(office: 'Lisbon, Portugal', remote: false),
                200
            ),
        ]);

        $source = new PersonioGlobalSource([
            'example' => ['name' => 'Empresa Exemplo'],
        ]);

        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_it_supports_personio_com_tenants(): void
    {
        $url = 'https://example.jobs.personio.com/xml?language=pt';
        Http::fake([
            $url => Http::response($this->feed(domain: 'personio.com'), 200),
        ]);

        $source = new PersonioGlobalSource([
            'example' => [
                'name' => 'Empresa Exemplo',
                'domain' => 'personio.com',
            ],
        ]);

        $vacancies = collect($source->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame(
            'https://example.jobs.personio.com/job/12345',
            $vacancies[0]['application_url']
        );
    }

    public function test_factory_registers_the_global_personio_source(): void
    {
        $factory = app(VacancySourceFactory::class);

        $this->assertArrayHasKey('personio-global', $factory->all());
    }

    public function test_it_continues_when_a_tenant_feed_fails(): void
    {
        $secondUrl = 'https://second.jobs.personio.de/xml?language=pt';
        Http::fake([
            self::FEED_URL => Http::response('Unavailable', 503),
            $secondUrl => Http::response($this->feed(), 200),
        ]);

        $source = new PersonioGlobalSource([
            'example' => ['name' => 'Empresa Exemplo'],
            'second' => ['name' => 'Segunda Empresa'],
        ]);

        $vacancies = collect($source->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('Segunda Empresa', $vacancies[0]['company']);
        $this->assertSame('second:12345', $vacancies[0]['external_id']);
    }

    private function feed(
        string $office = 'Rio de Janeiro, Brasil',
        bool $remote = true,
        string $createdAt = '2026-12-04T10:30:00+00:00',
        string $domain = 'personio.de',
    ): string {
        $location = $remote ? 'Trabalho remoto no Brasil.' : 'Atuação presencial.';
        return '<?xml version="1.0" encoding="UTF-8"?>'
            . '<workzag-jobs><position>'
            . '<id>12345</id>'
            . '<subcompany></subcompany>'
            . '<office>' . htmlspecialchars($office, ENT_XML1) . '</office>'
            . '<department>Tecnologia</department>'
            . '<recruitingCategory>Engineering</recruitingCategory>'
            . '<name>Desenvolvedor PHP Júnior</name>'
            . '<jobDescriptions><jobDescription>'
            . '<name>Descrição</name>'
            . '<value><![CDATA[<p>Desenvolvimento com PHP e Laravel. ' . $location . '</p>]]></value>'
            . '</jobDescription></jobDescriptions>'
            . '<employmentType>permanent</employmentType>'
            . '<seniority>entry-level</seniority>'
            . '<schedule>full-time</schedule>'
            . '<yearsOfExperience>lt-1</yearsOfExperience>'
            . ($createdAt !== '' ? '<createdAt>' . $createdAt . '</createdAt>' : '')
            . '</position></workzag-jobs>';
    }
}
