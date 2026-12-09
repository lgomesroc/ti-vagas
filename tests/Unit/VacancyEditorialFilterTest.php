<?php

namespace Tests\Unit;

use App\Services\VacancyEditorialFilter;
use App\Services\VacancyLocationFilter;
use PHPUnit\Framework\TestCase;

class VacancyEditorialFilterTest extends TestCase
{
    private VacancyEditorialFilter $filter;

    protected function setUp(): void
    {
        parent::setUp();

        $this->filter = new VacancyEditorialFilter(
            new VacancyLocationFilter()
        );
    }

    public function test_accepts_junior_development_vacancy_in_brazil(): void
    {
        $this->assertTrue($this->filter->isEligible($this->vacancy(), 'greenhouse'));
    }

    public function test_rejects_internship_before_persistence(): void
    {
        $this->assertFalse($this->filter->isEligible(
            $this->vacancy(['title' => 'Estágio em Desenvolvimento']),
            'greenhouse'
        ));
    }

    public function test_rejects_senior_vacancy_before_persistence(): void
    {
        $this->assertFalse($this->filter->isEligible(
            $this->vacancy(['title' => 'Desenvolvedor Backend Sênior']),
            'greenhouse'
        ));
    }

    public function test_rejects_mid_vacancy_in_title(): void
    {
        $this->assertFalse($this->filter->isEligible(
            $this->vacancy(['title' => 'Angular Front-End Developer Mid']),
            'greenhouse'
        ));
    }

    public function test_rejects_intermediate_vacancy_mentioned_in_description(): void
    {
        $this->assertFalse($this->filter->isEligible(
            $this->vacancy([
                'title' => 'Angular Front-End Developer',
                'description' => 'We are looking for an intermediate-level developer with Angular experience.',
            ]),
            'greenhouse'
        ));
    }

    public function test_rejects_vacancy_requiring_three_or_more_years(): void
    {
        $this->assertFalse($this->filter->isEligible(
            $this->vacancy([
                'description' => 'Requisitos: 5 anos de experiência com PHP.',
            ]),
            'greenhouse'
        ));
    }

    public function test_rejects_non_technology_role(): void
    {
        $this->assertFalse($this->filter->isEligible(
            $this->vacancy(['title' => 'Analista Financeiro Júnior']),
            'greenhouse'
        ));
    }

    public function test_rejects_vacancy_outside_brazil(): void
    {
        $this->assertFalse($this->filter->isEligible(
            $this->vacancy([
                'location' => 'London, United Kingdom',
                'work_model' => 'Presencial',
            ]),
            'greenhouse'
        ));
    }

    public function test_rejects_telecom_role_identified_in_title(): void
    {
        $this->assertFalse($this->filter->isEligible(
            $this->vacancy([
                'title' => 'Analista de Suporte Telecom Júnior',
                'description' => 'Suporte técnico e monitoramento de redes de telecomunicações.',
            ]),
            'nort'
        ));
    }

    public function test_rejects_noc_telecom_role_with_generic_title_and_protocol_requirements(): void
    {
        $this->assertFalse($this->filter->isEligible(
            $this->vacancy([
                'title' => 'JOB 68 - Suporte L1 NOC Telecom',
                'description' => 'Suporte N1 em operadora de internet. Monitoramento de rede, incidentes DWDM, IP, MPLS, BGP, OSPF e EIGRP. Experiência de 2 anos.',
                'work_model' => 'Presencial',
            ]),
            'nort'
        ));
    }

    public function test_accepts_generic_n1_it_support_role_with_technical_context(): void
    {
        $this->assertTrue($this->filter->isEligible(
            $this->vacancy([
                'title' => 'JOB 72 - Atendimento Técnico',
                'description' => 'Atendimento de suporte técnico N1, diagnóstico de problemas e resolução de incidentes em estações Windows, Active Directory e hardware. Experiência de até 2 anos.',
                'work_model' => 'Presencial',
            ]),
            'nort'
        ));
    }

    private function vacancy(array $overrides = []): array
    {
        return array_replace([
            'title' => 'Desenvolvedor Backend Júnior',
            'description' => 'Atuação com PHP e Laravel. Experiência de até 2 anos.',
            'location' => 'Brasil',
            'work_model' => 'Remoto',
            'external_id' => 'job-123',
        ], $overrides);
    }

    public function test_it_reports_which_rule_rejected_a_vacancy(): void
    {
        $this->assertNull($this->filter->rejectionReason($this->vacancy(), 'greenhouse'));
        $this->assertSame(
            'seniority_in_title',
            $this->filter->rejectionReason($this->vacancy(['title' => 'Desenvolvedor PHP Senior']), 'greenhouse')
        );
    }

    public function test_company_age_is_not_treated_as_required_experience(): void
    {
        $this->assertTrue($this->filter->isEligible(
            $this->vacancy([
                'title' => 'Analista de Service Desk Junior - Rio de Janeiro/RJ',
                'description' => 'Somos uma empresa com mais de 20 anos de mercado. Atendimento de suporte técnico N1 a usuários.',
                'location' => 'Rio de Janeiro/RJ',
                'work_model' => 'Presencial',
            ]),
            'inhire'
        ));
    }

    public function test_minimum_years_requirement_is_still_rejected(): void
    {
        foreach (['Mínimo de 4 anos com PHP.', 'Pelo menos 3 anos em desenvolvimento.', '5+ years with Java.'] as $description) {
            $this->assertFalse($this->filter->isEligible(
                $this->vacancy(['description' => $description]),
                'inhire'
            ), $description);
        }
    }

    public function test_feminine_developer_titles_are_recognised(): void
    {
        $this->assertTrue($this->filter->isEligible(
            $this->vacancy(['title' => 'Pessoa Desenvolvedora Júnior', 'description' => 'Atuação com Java e Spring.']),
            'inhire'
        ));
    }

    public function test_explicit_junior_title_overrides_description_seniority_mentions(): void
    {
        $this->assertTrue($this->filter->isEligible(
            $this->vacancy([
                'title' => 'Analista de Sistemas Java - JR',
                'description' => 'Você trabalhará ao lado de desenvolvedores plenos e sêniores. Forte conhecimento em lógica de programação.',
            ]),
            'inhire'
        ));
    }

    public function test_senior_title_is_still_rejected_even_if_description_says_junior(): void
    {
        $this->assertFalse($this->filter->isEligible(
            $this->vacancy(['title' => 'Desenvolvedor Backend Sênior', 'description' => 'Time com vagas junior também. Atuação com PHP.']),
            'inhire'
        ));
    }
}
