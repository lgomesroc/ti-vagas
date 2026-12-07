<?php

namespace Tests\Feature;

use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckVacancyLinksCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_rechecks_old_expired_vacancies_and_reactivates_accessible_application_pages(): void
    {
        Http::fake([
            '*' => Http::response('<html><body>Candidate-se a esta oportunidade.</body></html>', 200),
        ]);

        $oldExpired = $this->makeVacancy([
            'external_id' => 'expired-old',
            'application_url' => 'https://careers.example.com/jobs/old',
            'availability_status' => 'expired',
            'availability_checked_at' => now()->subDays(8),
        ]);

        $recentExpired = $this->makeVacancy([
            'external_id' => 'expired-recent',
            'application_url' => 'https://careers.example.com/jobs/recent',
            'availability_status' => 'expired',
            'availability_checked_at' => now()->subDays(2),
        ]);

        $this->artisan('vacancies:check-links --limit=10')
            ->assertExitCode(0);

        $this->assertDatabaseHas('vacancies', [
            'id' => $oldExpired->id,
            'availability_status' => 'active',
            'availability_http_status' => 200,
        ]);

        $this->assertDatabaseHas('vacancies', [
            'id' => $recentExpired->id,
            'availability_status' => 'expired',
        ]);

        $this->assertDatabaseHas('vacancy_availability_checks', [
            'vacancy_id' => $oldExpired->id,
            'check_type' => 'http',
            'status' => 'active',
            'http_status' => 200,
        ]);

        Http::assertSentCount(1);
    }

    private function makeVacancy(array $overrides = []): Vacancy
    {
        return Vacancy::query()->forceCreate(array_replace([
            'title' => 'Desenvolvedor PHP Júnior',
            'company' => 'Empresa de Teste',
            'description' => 'Descrição da oportunidade.',
            'location' => 'Remoto - Brasil',
            'work_model' => 'Remoto',
            'employment_type' => 'CLT',
            'application_url' => 'https://careers.example.com/jobs/123',
            'source' => 'test-source',
            'external_id' => 'test-' . uniqid(),
            'original_published_at' => now()->subDays(5),
            'collected_at' => now(),
            'availability_status' => 'active',
        ], $overrides));
    }
}
