<?php

namespace Tests\Feature;

use App\Models\Vacancy;
use App\Models\VacancyAvailabilityCheck;
use App\Services\VacancyVisibilityReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VacancyVisibilityReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_explains_why_vacancies_are_hidden(): void
    {
        $this->makeVacancy('visible', ['title' => 'Desenvolvedor PHP Junior Visivel']);

        $expired = $this->makeVacancy('expired', ['title' => 'Desenvolvedor PHP Junior Encerrada']);
        $expired->forceFill(['availability_status' => 'expired'])->save();
        VacancyAvailabilityCheck::query()->create([
            'vacancy_id' => $expired->id,
            'check_type' => 'http',
            'status' => 'expired',
            'http_status' => 404,
            'checked_url' => $expired->application_url,
            'final_url' => null,
            'reason' => 'A página respondeu HTTP 404 em verificações consecutivas.',
            'response_time_ms' => 10,
            'checked_at' => now(),
        ]);

        $this->makeVacancy('senior', ['title' => 'Desenvolvedor PHP Senior']);
        $this->makeVacancy('old', [
            'title' => 'Desenvolvedor PHP Junior Antiga',
            'original_published_at' => now()->subDays(90),
        ]);
        $this->makeVacancy('hybrid', [
            'title' => 'Desenvolvedor Java Junior Hibrido',
            'description' => 'Trabalho híbrido na sede da empresa.',
            'location' => 'Campinas - SP',
            'work_model' => 'Híbrido',
        ]);
        // Outra fonte não entra na contagem.
        $this->makeVacancy('other', ['title' => 'Desenvolvedor PHP Junior Outra'], 'linkedin-jobs');

        $data = app(VacancyVisibilityReport::class)->build('gupy', null);

        $this->assertSame(5, $data['total']);
        $this->assertSame(['active' => 4, 'expired' => 1], $data['by_status']);
        $this->assertSame(1, $data['outside_window']['older_than_60_days']);
        $this->assertSame(0, $data['outside_window']['no_date']);
        $this->assertSame(3, $data['candidates']);
        $this->assertSame(1, $data['hidden_editorial']);
        $this->assertSame(2, $data['visible_editorial']);
        $this->assertSame(1, $data['hidden_region']);
        $this->assertSame(1, $data['hidden_region_without_municipality']);
        $this->assertSame(1, $data['visible_region']);
        $this->assertSame(
            [['A página respondeu HTTP 404 em verificações consecutivas.', 1]],
            $data['expired_reasons']
        );
    }

    public function test_command_runs_and_prints_the_funnel(): void
    {
        $this->makeVacancy('visible', ['title' => 'Desenvolvedor PHP Junior Visivel']);

        $this->artisan('vacancies:visibility-report', ['--source' => ['gupy'], '--ibge' => '0000000'])
            ->expectsOutputToContain('Fonte: gupy*')
            ->expectsOutputToContain('VISÍVEIS para o visitante simulado')
            ->assertSuccessful();
    }

    /**
     * @param array<string,mixed> $overrides
     */
    private function makeVacancy(string $key, array $overrides = [], string $source = 'gupy-global'): Vacancy
    {
        return Vacancy::query()->create(array_merge([
            'title' => 'Desenvolvedor PHP Junior',
            'company' => 'Empresa ' . $key,
            'description' => 'Descrição da oportunidade.',
            'location' => 'Remoto - Brasil',
            'work_model' => 'Remoto',
            'employment_type' => 'CLT',
            'application_url' => 'https://empresa.gupy.io/jobs/' . $key,
            'source' => $source,
            'external_id' => $key,
            'original_published_at' => now()->subDay(),
            'collected_at' => now(),
        ], $overrides));
    }
}
