<?php

namespace Tests\Feature;

use App\Models\Vacancy;
use App\Sources\InhireGlobalSource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InhireKnownJobIdsTest extends TestCase
{
    use RefreshDatabase;

    public function test_expired_vacancies_are_not_treated_as_known_so_they_can_be_reactivated(): void
    {
        $this->makeVacancy('inhire-global', 'acme:job-active', 'active');
        $this->makeVacancy('inhire-global', 'acme:job-suspect', 'suspect');
        $this->makeVacancy('inhire-global', 'acme:job-expired', 'expired');
        $this->makeVacancy('inhire-acme', 'legacy-active', 'active');
        $this->makeVacancy('inhire-acme', 'legacy-expired', 'expired');
        // Outra empresa não deve interferir.
        $this->makeVacancy('inhire-global', 'other:job-1', 'active');

        $known = $this->knownIds(['acme', 'other']);

        $this->assertEqualsCanonicalizing(
            ['job-active', 'job-suspect', 'legacy-active'],
            $known['acme']
        );
        $this->assertSame(['job-1'], $known['other']);
    }

    /**
     * @param array<int,string> $tenants
     * @return array<string,array<int,string>>
     */
    private function knownIds(array $tenants): array
    {
        $method = new \ReflectionMethod(InhireGlobalSource::class, 'knownJobIdsByTenant');
        $method->setAccessible(true);

        return $method->invoke(new InhireGlobalSource(), $tenants);
    }

    private function makeVacancy(string $source, string $externalId, string $status): Vacancy
    {
        $vacancy = Vacancy::query()->create([
            'title' => 'Desenvolvedor PHP Junior',
            'company' => 'Empresa de Teste',
            'description' => 'Descrição da oportunidade.',
            'location' => 'Remoto - Brasil',
            'work_model' => 'Remoto',
            'employment_type' => 'CLT',
            'application_url' => 'https://acme.inhire.app/vagas/' . md5($externalId),
            'source' => $source,
            'external_id' => $externalId,
            'original_published_at' => now()->subDay(),
            'collected_at' => now(),
        ]);

        $vacancy->forceFill(['availability_status' => $status])->save();

        return $vacancy;
    }
}
