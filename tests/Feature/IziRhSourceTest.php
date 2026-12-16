<?php

namespace Tests\Feature;

use App\Sources\IziRhSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class IziRhSourceTest extends TestCase
{
    public function test_it_collects_embraer_technology_vacancies_using_the_public_api(): void
    {
        $firstPage = [];
        for ($i = 1; $i <= 20; $i++) {
            $firstPage[] = $this->vacancy([
                'id' => 'job-' . $i,
                'createdAt' => now()->subDays(2)->toIso8601String(),
            ]);
        }

        Http::fakeSequence()
            ->push([
                'result' => [
                    'data' => $firstPage,
                    'vacanciesNumber' => 21,
                ],
            ], 200)
            ->push([
                'result' => [
                    'data' => [
                        $this->vacancy([
                            'id' => 'job-21',
                            'createdAt' => now()->subDay()->toIso8601String(),
                        ]),
                    ],
                    'vacanciesNumber' => 21,
                ],
            ], 200);

        Http::preventStrayRequests();

        $source = $this->makeSource(maxJobs: 30);
        $vacancies = iterator_to_array($source->fetch());

        $this->assertCount(21, $vacancies);
        $this->assertSame('job-1', $vacancies[0]['external_id']);
        $this->assertSame('Embraer', $vacancies[0]['company']);
        $this->assertSame('Desenvolvedor(a) de Software Júnior', $vacancies[0]['title']);
        $this->assertSame('São José dos Campos, SP, Brasil', $vacancies[0]['location']);
        $this->assertSame('Presencial', $vacancies[0]['work_model']);
        $this->assertSame('Efetivo', $vacancies[0]['employment_type']);
        $this->assertTrue($vacancies[0]['source_is_technology']);
        $this->assertStringContainsString('PCD', $vacancies[0]['description']);
        $this->assertSame('https://embraer.izirh.io/', $vacancies[0]['application_url']);

        Http::assertSentCount(2);
        Http::assertSent(fn ($request) =>
            $request->url() === 'https://izi-api.izirh.io/api/sertec-ms-candidates'
            && $request['command'] === 'get_available_vacancies'
            && $request['payload']['companyId'] === '3LOuTjakpf9YrBW1iRb9'
            && $request['payload']['subdomain'] === 'embraer.izirh.io'
            && $request['payload']['offset'] === 20
        );
    }

    public function test_it_discards_non_technology_roles_from_the_embraer_listing(): void
    {
        Http::fake([
            'izi-api.izirh.io/api/sertec-ms-candidates' => Http::response([
                'result' => [
                    'data' => [
                        $this->vacancy([
                            'id' => 'finance-1',
                            'name' => 'Analista Financeiro Júnior',
                        ]),
                        $this->vacancy([
                            'id' => 'tech-1',
                            'name' => 'Analista de Sistemas Júnior',
                        ]),
                    ],
                    'vacanciesNumber' => 2,
                ],
            ], 200),
        ]);

        Http::preventStrayRequests();

        $vacancies = iterator_to_array($this->makeSource()->fetch());

        $this->assertCount(1, $vacancies);
        $this->assertSame('tech-1', $vacancies[0]['external_id']);
    }

    public function test_factory_registers_the_embraer_izirh_source(): void
    {
        $factory = app(\\App\\Services\\VacancySourceFactory::class);

        $this->assertArrayHasKey('izirh-embraer', $factory->all());
    }

    private function makeSource(int $maxJobs = 1000): IziRhSource
    {
        return new IziRhSource(
            companyId: '3LOuTjakpf9YrBW1iRb9',
            subdomain: 'embraer.izirh.io',
            companyName: 'Embraer',
            maxJobs: $maxJobs,
            pageSize: 20,
        );
    }

    private function vacancy(array $overrides = []): array
    {
        return array_replace([
            'id' => 'job-1',
            'name' => 'Desenvolvedor(a) de Software Júnior',
            'createdAt' => now()->subDays(3)->toIso8601String(),
            'workModel' => [
                'name' => 'Presencial',
            ],
            'city' => 'São José dos Campos',
            'state' => 'SP',
            'typeContraction' => [
                'name' => 'Efetivo',
            ],
            'pcd' => true,
            'pcdCategory' => 'OPEN_FOR_PCD',
            'benefits' => [
                'Vale Alimentação',
                'Convênio Médico',
            ],
        ], $overrides);
    }
}
