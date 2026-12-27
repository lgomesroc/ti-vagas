<?php

namespace Tests\Feature;

use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VacancyControllerTest extends TestCase
{
    use RefreshDatabase;

    private function createVacancy(array $attributes = []): Vacancy
    {
        return Vacancy::create(array_merge([
            'title' => 'Desenvolvedor PHP Junior',
            'company' => 'Empresa de Testes',
            'description' => 'Vaga para desenvolvedor PHP junior com conhecimentos em Laravel.',
            'location' => 'Remoto - Brasil',
            'work_model' => 'Remoto',
            'employment_type' => 'CLT',
            'salary' => 'A combinar',
            'application_url' => 'https://example.com/candidatar',
            'source' => 'test',
            'external_id' => uniqid('vacancy-', true),
            'original_published_at' => now()->subDays(5),
            'collected_at' => now(),
        ], $attributes));
    }

    private function getAcceptedTerms()
    {
        return $this->withCookie(
            'ti_vagas_terms_accepted',
            '1.0'
        );
    }

    public function test_vacancy_listing_is_readable_without_terms_acceptance(): void
    {
        $response = $this->get(route('vacancies.index'));

        $response->assertOk()->assertSee('id="aviso-termos"', false);
    }

    public function test_vacancy_details_are_readable_without_terms_acceptance(): void
    {
        $vacancy = $this->createVacancy();

        $response = $this->get(route('vacancies.show', $vacancy));

        $response->assertOk()->assertSee($vacancy->title);
    }

    public function test_manually_hidden_vacancy_is_removed_without_affecting_others(): void
    {
        $hidden = $this->createVacancy(['title' => 'Desenvolvedor PHP Junior Retirada']);
        $visible = $this->createVacancy(['title' => 'Desenvolvedor PHP Junior Mantida']);
        config(['hidden_vacancies.ids' => [$hidden->id]]);

        $this->getAcceptedTerms()
            ->get(route('vacancies.index'))
            ->assertOk()
            ->assertDontSee($hidden->title)
            ->assertSee($visible->title);

        $this->getAcceptedTerms()
            ->get(route('vacancies.show', $hidden))
            ->assertNotFound();
        $this->getAcceptedTerms()
            ->get(route('vacancies.show', $visible))
            ->assertOk();

        $this->assertDatabaseHas('vacancies', ['id' => $hidden->id]);
    }

    public function test_unavailable_vacancy_does_not_appear_in_listing(): void
    {
        $vacancy = $this->createVacancy([
            'description' => 'Esta vaga foi encerrada e não aceita mais candidaturas.',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertDontSee($vacancy->title);
        $response->assertDontSee($vacancy->company);
    }

    public function test_suspect_vacancy_still_appears_in_listing_and_expired_one_does_not(): void
    {
        $suspect = $this->createVacancy([
            'title' => 'Desenvolvedor PHP Junior Suspeita',
        ]);
        $suspect->forceFill(['availability_status' => 'suspect'])->save();
        $expired = $this->createVacancy([
            'title' => 'Desenvolvedor PHP Junior Encerrada',
        ]);
        $expired->forceFill(['availability_status' => 'expired'])->save();

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertSee($suspect->title);
        $response->assertDontSee($expired->title);

        $this->getAcceptedTerms()
            ->get(route('vacancies.show', $suspect))
            ->assertOk();
        $this->getAcceptedTerms()
            ->get(route('vacancies.show', $expired))
            ->assertNotFound();
    }

    public function test_unavailable_vacancy_returns_404_when_accessed_directly(): void
    {
        $vacancy = $this->createVacancy([
            'description' => 'Esta vaga foi encerrada e não aceita mais candidaturas.',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.show', $vacancy));

        $response->assertNotFound();
    }

    public function test_available_vacancy_appears_in_listing(): void
    {
        $vacancy = $this->createVacancy();

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertSee($vacancy->title);
        $response->assertSee($vacancy->company);
        $response->assertDontSee('CLT');
        $response->assertDontSee('A combinar');
    }

    public function test_listing_can_be_filtered_by_company(): void
    {
        $matching = $this->createVacancy([
            'company' => 'TransFast Tecnologia',
            'title' => 'Desenvolvedor PHP Júnior',
        ]);

        $other = $this->createVacancy([
            'company' => 'Outra Empresa',
            'title' => 'Desenvolvedor C# Júnior',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index', ['company' => 'TransFast']));

        $response->assertOk();
        $response->assertSee($matching->title);
        $response->assertSee($matching->company);
        $response->assertDontSee($other->title);
        $response->assertDontSee($other->company);
    }

    public function test_vacancy_details_link_to_other_vacancies_from_the_same_company(): void
    {
        $vacancy = $this->createVacancy([
            'company' => 'TransFast Tecnologia',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.show', $vacancy));

        $response->assertOk();
        $response->assertSee(route('vacancies.index', ['company' => $vacancy->company]));
        $response->assertSee('Ver outras vagas');
        $response->assertSee('Candidatar-se na empresa');
    }

    public function test_available_vacancy_can_be_accessed_directly(): void
    {
        $vacancy = $this->createVacancy();

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.show', $vacancy));

        $response->assertOk();
        $response->assertSee($vacancy->title);
        $response->assertSee($vacancy->company);
        $response->assertSee('https://example.com/candidatar');
        $response->assertSee('A combinar');
    }

    public function test_vacancy_older_than_60_days_does_not_appear_in_listing(): void
    {
        $vacancy = $this->createVacancy([
            'original_published_at' => now()->subDays(61),
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertDontSee($vacancy->title);
        $response->assertDontSee($vacancy->company);
    }

    public function test_vacancy_older_than_60_days_returns_404_when_accessed_directly(): void
    {
        $vacancy = $this->createVacancy([
            'original_published_at' => now()->subDays(61),
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.show', $vacancy));

        $response->assertNotFound();
    }

    public function test_vacancy_with_future_publication_date_does_not_appear_in_listing(): void
    {
        $vacancy = $this->createVacancy([
            'original_published_at' => now()->addDay(),
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertDontSee($vacancy->title);
        $response->assertDontSee($vacancy->company);
    }

    public function test_vacancy_with_future_publication_date_returns_404_when_accessed_directly(): void
    {
        $vacancy = $this->createVacancy([
            'original_published_at' => now()->addDay(),
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.show', $vacancy));

        $response->assertNotFound();
    }

    public function test_vacancies_requiring_three_or_more_years_do_not_appear_in_listing(): void
    {
        $experienceRequirements = [
            '5+ years in DevOps, SRE or cloud infrastructure.',
            '8 years of experience in infrastructure.',
            '10 years of experience in software development.',
        ];

        $vacancies = collect($experienceRequirements)
            ->map(function (string $description, int $index) {
                return $this->createVacancy([
                    'title' => 'DevOps Engineer Junior Test ' . ($index + 1),
                    'company' => 'Empresa Teste ' . ($index + 1),
                    'description' => $description,
                ]);
            });

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();

        foreach ($vacancies as $vacancy) {
            $response->assertDontSee($vacancy->title);
            $response->assertDontSee($vacancy->company);
        }
    }

    public function test_vacancies_requiring_three_or_more_years_return_404_when_accessed_directly(): void
    {
        $experienceRequirements = [
            '5+ years in DevOps, SRE or cloud infrastructure.',
            '8 years of experience in infrastructure.',
            '10 years of experience in software development.',
        ];

        $vacancies = collect($experienceRequirements)
            ->map(function (string $description, int $index) {
                return $this->createVacancy([
                    'title' => 'DevOps Engineer Junior Test ' . ($index + 1),
                    'company' => 'Empresa Teste ' . ($index + 1),
                    'description' => $description,
                ]);
            });

        foreach ($vacancies as $vacancy) {
            $response = $this->getAcceptedTerms()
                ->get(route('vacancies.show', $vacancy));

            $response->assertNotFound();
        }
    }

    public function test_support_vacancy_without_explicit_junior_seniority_is_listed(): void
    {
        $vacancy = $this->createVacancy([
            'title' => 'Analista de Suporte Técnico',
            'description' => 'Atendimento técnico aos usuários e resolução de incidentes.',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertSee($vacancy->title);
        $response->assertSee($vacancy->company);
    }

    public function test_software_engineer_i_without_junior_keyword_is_listed(): void
    {
        $vacancy = $this->createVacancy([
            'title' => 'Software Engineer I',
            'description' => 'Desenvolvimento de software com Java.',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertSee($vacancy->title);
        $response->assertSee($vacancy->company);
    }

    public function test_dotnet_developer_without_junior_seniority_is_listed(): void
    {
        $vacancy = $this->createVacancy([
            'title' => '.NET Developer',
            'description' => 'Desenvolvimento de aplicações utilizando C# e .NET.',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertSee($vacancy->title);
        $response->assertSee($vacancy->company);
    }

    public function test_internship_vacancy_is_not_listed(): void
    {
        $vacancy = $this->createVacancy([
            'title' => 'Estagiário de Desenvolvimento PHP',
            'description' => 'Oportunidade de estágio para desenvolvimento PHP.',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertDontSee($vacancy->title);
        $response->assertDontSee($vacancy->company);
    }

    public function test_internship_in_english_is_not_listed(): void
    {
        $vacancy = $this->createVacancy([
            'title' => 'Software Development Intern',
            'description' => 'Internship opportunity for software development.',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertDontSee($vacancy->title);
        $response->assertDontSee($vacancy->company);
    }

    public function test_trainee_vacancy_is_not_listed(): void
    {
        $vacancy = $this->createVacancy([
            'title' => 'Trainee de Tecnologia',
            'description' => 'Programa trainee para profissionais de tecnologia.',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertDontSee($vacancy->title);
        $response->assertDontSee($vacancy->company);
    }

    public function test_sap_abap_vacancy_is_not_listed(): void
    {
        $vacancy = $this->createVacancy([
            'title' => 'Desenvolvedor SAP ABAP Júnior',
            'description' => 'Desenvolvimento e manutenção de soluções SAP ABAP.',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertDontSee($vacancy->title);
        $response->assertDontSee($vacancy->company);
    }

    public function test_erp_specialist_vacancy_is_not_listed(): void
    {
        $vacancy = $this->createVacancy([
            'title' => 'Analista ERP Júnior',
            'description' => 'Atuação especializada em implantação e suporte ERP.',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertDontSee($vacancy->title);
        $response->assertDontSee($vacancy->company);
    }

    public function test_crm_specialist_vacancy_is_not_listed(): void
    {
        $vacancy = $this->createVacancy([
            'title' => 'Analista CRM Júnior',
            'description' => 'Administração e configuração de plataforma CRM.',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertDontSee($vacancy->title);
        $response->assertDontSee($vacancy->company);
    }

    public function test_data_science_and_bi_specialist_vacancies_are_not_listed(): void
    {
        $titles = [
            'Cientista de Dados Júnior',
            'Engenheiro de Dados Júnior',
            'Analista de BI Júnior',
            'Data Scientist Junior',
            'Data Engineer Junior',
        ];

        $vacancies = collect($titles)
            ->map(function (string $title, int $index) {
                return $this->createVacancy([
                    'title' => $title,
                    'company' => 'Empresa de Dados ' . $index,
                    'description' => 'Atuação profissional especializada na área de dados.',
                ]);
            });

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();

        foreach ($vacancies as $vacancy) {
            $response->assertDontSee($vacancy->title);
            $response->assertDontSee($vacancy->company);
        }
    }

    public function test_machine_learning_specialist_vacancy_is_not_listed(): void
    {
        $vacancy = $this->createVacancy([
            'title' => 'Machine Learning Engineer Junior',
            'description' => 'Desenvolvimento de modelos de machine learning.',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertDontSee($vacancy->title);
        $response->assertDontSee($vacancy->company);
    }

    public function test_conventional_developer_vacancy_is_not_excluded_by_incidental_data_or_erp_mentions(): void
    {
        $vacancy = $this->createVacancy([
            'title' => 'Desenvolvedor Backend PHP Júnior',
            'description' => 'Desenvolvimento de APIs com Laravel e integração com sistemas ERP. Conhecimento em BI é considerado diferencial.',
        ]);

        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertSee($vacancy->title);
        $response->assertSee($vacancy->company);
    }
    public function test_listing_paginates_twelve_eligible_vacancies_and_preserves_page_navigation(): void
    {
        collect(range(1, 13))->each(function (int $number) {
            $this->createVacancy([
                'title' => sprintf('Desenvolvedor PHP Junior %02d', $number),
                'company' => sprintf('Empresa %02d', $number),
                'external_id' => 'pagination-' . $number,
            ]);
        });

        $firstPage = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $firstPage->assertOk();
        $firstPage->assertSee('Desenvolvedor PHP Junior 13');
        $firstPage->assertDontSee('Desenvolvedor PHP Junior 01');
        $firstPage->assertSee('page=2');

        $secondPage = $this->getAcceptedTerms()
            ->get(route('vacancies.index', ['page' => 2]));

        $secondPage->assertOk();
        $secondPage->assertSee('Desenvolvedor PHP Junior 01');
        $secondPage->assertDontSee('Desenvolvedor PHP Junior 13');
        $secondPage->assertSee('page=1');
    }


    public function test_listing_displays_kabum_as_a_manual_company_source_on_99jobs(): void
    {
        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertSee('KaBuM!');
        $response->assertSee('https://99jobs.com/kabum/jobs');
        $response->assertSee('Consulta manual; as vagas não são importadas automaticamente.');
    }

    public function test_listing_displays_smart_fit_and_bio_ritmo_as_manual_99jobs_sources(): void
    {
        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertSee('Smart Fit');
        $response->assertSee('https://gruposmartfit.99jobs.com/vagas/grupo/smart-fit');
        $response->assertSee('Bio Ritmo');
        $response->assertSee('https://gruposmartfit.99jobs.com/vagas/grupo/bioritmo');
        $response->assertSee('Consulta manual; as vagas não são importadas automaticamente.');
    }

    public function test_listing_displays_travelex_as_a_manual_company_source_without_automated_platform_links(): void
    {
        $response = $this->getAcceptedTerms()
            ->get(route('vacancies.index'));

        $response->assertOk();
        $response->assertDontSee('Mais lugares para encontrar vagas');
        $response->assertSee('Grupo Travelex Confidence');
        $response->assertSee('https://www.99jobs.com/grupo-travelex-confidence/jobs');
        $response->assertSee('Consulta manual; as vagas não são importadas automaticamente.');
        $response->assertDontSee('Eleven');
        $response->assertDontSee('Curriculum.com.br');
        $response->assertDontSee('Fourtalent');
        $response->assertDontSee('foursys.com.br/carreiras');
    }

}
