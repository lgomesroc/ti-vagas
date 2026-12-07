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

    public function test_expired_only_dry_run_lists_only_old_expired_vacancies_without_mutating_them(): void
    {
        Http::fake();

        $oldExpired = $this->makeVacancy([
            'external_id' => 'dry-run-expired-old',
            'availability_status' => 'expired',
            'availability_checked_at' => now()->subDays(9),
        ]);

        $this->makeVacancy([
            'external_id' => 'dry-run-expired-recent',
            'availability_status' => 'expired',
            'availability_checked_at' => now()->subDays(2),
        ]);

        $active = $this->makeVacancy([
            'external_id' => 'dry-run-active',
            'availability_status' => 'active',
            'availability_checked_at' => now(),
        ]);

        $this->artisan('vacancies:check-links --expired-only --dry-run --limit=10')
            ->expectsOutputToContain('Vagas elegíveis para verificação: 1')
            ->expectsOutputToContain("#{$oldExpired->id} Empresa de Teste")
            ->assertExitCode(0);

        $this->assertDatabaseHas('vacancies', [
            'id' => $oldExpired->id,
            'availability_status' => 'expired',
        ]);

        $this->assertDatabaseHas('vacancies', [
            'id' => $active->id,
            'availability_status' => 'active',
        ]);

        $this->assertDatabaseCount('vacancy_availability_checks', 0);
        Http::assertNothingSent();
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
