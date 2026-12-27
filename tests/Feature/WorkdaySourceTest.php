<?php

namespace Tests\Feature;

use App\Sources\WorkdaySource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WorkdaySourceTest extends TestCase
{
    public function test_it_registers_insights_by_kantar_on_its_official_workday_tenant(): void
    {
        $company = config('vacancy_sources.workday.companies.kantar-insights');

        $this->assertSame('kantar.wd3.myworkdayjobs.com', $company['host']);
        $this->assertSame('kantar', $company['tenant']);
        $this->assertSame('KANTAR', $company['site']);
        $this->assertSame('pt-BR', $company['locale']);
        $this->assertSame('Insights by Kantar', $company['name']);
    }

    public function test_it_registers_electrolux_on_its_official_workday_tenant(): void
    {
        $company = config('vacancy_sources.workday.companies.electrolux');

        $this->assertSame('electrolux.wd3.myworkdayjobs.com', $company['host']);
        $this->assertSame('electrolux', $company['tenant']);
        $this->assertSame('ElectroluxCareerSite', $company['site']);
        $this->assertSame('pt-BR', $company['locale']);
        $this->assertSame('Electrolux', $company['name']);
    }

    private const ENDPOINT =
        'https://pwc.wd3.myworkdayjobs.com/wday/cxs/pwc/Global_Experienced_Careers/jobs';

    public function test_it_collects_a_junior_vacancy_and_fetches_its_details(): void
    {
        Http::fake(function ($request) {
            return match ($request->url()) {
                self::ENDPOINT => Http::response([
                    'total' => 1,
                    'jobPostings' => [[
                        'title' => 'Desenvolvedor C# Júnior',
                        'externalPath' => '/job/Rio-de-Janeiro/123',
                        'locationsText' => 'Rio de Janeiro, Brazil',
                    ]],
                ]),
                'https://pwc.wd3.myworkdayjobs.com/wday/cxs/pwc/Global_Experienced_Careers/job/Rio-de-Janeiro/123'
                    => Http::response([
                        'jobPostingInfo' => [
                            'title' => 'Desenvolvedor C# Júnior',
                            'jobDescription' => '<p>Desenvolvimento de aplicações.</p>',
                            'startDate' => '2026-11-10',
                            'location' => 'Rio de Janeiro, Brazil',
                            'remoteType' => 'Onsite',
                            'jobReqId' => 'REQ-123',
                            'externalUrl' => 'https://pwc.example/jobs/REQ-123',
                            'timeType' => 'full_time',
                        ],
                    ]),
                default => Http::response(['unexpected_url' => $request->url()], 500),
            };
        });

        $source = new WorkdaySource(
            host: 'pwc.wd3.myworkdayjobs.com',
            tenant: 'pwc',
            site: 'Global_Experienced_Careers',
            companyName: 'PwC',
            locale: 'pt-BR',
        );

        $vacancies = collect($source->fetch())->all();

        $this->assertCount(1, $vacancies);
        $this->assertSame('PwC', $vacancies[0]['company']);
        $this->assertSame('REQ-123', $vacancies[0]['external_id']);
        $this->assertSame('Presencial', $vacancies[0]['work_model']);
        $this->assertSame('Tempo integral', $vacancies[0]['employment_type']);
        $this->assertSame('https://pwc.example/jobs/REQ-123', $vacancies[0]['application_url']);
        $this->assertStringNotContainsString('<p>', $vacancies[0]['description']);
    }

    public function test_it_stops_when_the_workday_listing_is_empty(): void
    {
        Http::fake(function ($request) {
            if ($request->url() !== self::ENDPOINT) {
                return Http::response(['unexpected_url' => $request->url()], 500);
            }

            return Http::response([
                'total' => 0,
                'jobPostings' => [],
            ]);
        });

        $source = new WorkdaySource(
            host: 'pwc.wd3.myworkdayjobs.com',
            tenant: 'pwc',
            site: 'Global_Experienced_Careers',
            companyName: 'PwC',
        );

        $this->assertSame([], collect($source->fetch())->all());
    }

    public function test_it_builds_the_application_url_without_a_locale_prefix_when_configured(): void
    {
        $endpoint = 'https://abcfinancial.wd5.myworkdayjobs.com/wday/cxs/abcfinancial/ABCFinancialServices/jobs';
        $detailUrl = 'https://abcfinancial.wd5.myworkdayjobs.com/wday/cxs/abcfinancial/ABCFinancialServices/job/Brazil/Desenvolvedor-Backend-Jr_REQ-1604';

        Http::fake(function ($request) use ($endpoint, $detailUrl) {
            return match ($request->url()) {
                $endpoint => Http::response([
                    'total' => 1,
                    'jobPostings' => [[
                        'title' => 'Desenvolvedor Backend Jr',
                        'externalPath' => '/job/Brazil/Desenvolvedor-Backend-Jr_REQ-1604',
                        'locationsText' => 'Brazil',
                    ]],
                ]),
                $detailUrl => Http::response([
                    'jobPostingInfo' => [
                        'title' => 'Desenvolvedor Backend Jr',
                        'jobDescription' => '<p>Backend development with C# and .NET.</p>',
                        'startDate' => '2026-11-16',
                        'location' => 'Brazil',
                        'remoteType' => 'Remote',
                        'jobReqId' => 'REQ -1604',
                        'externalUrl' => '',
                        'timeType' => 'full_time',
                    ],
                ]),
                default => Http::response(['unexpected_url' => $request->url()], 500),
            };
        });

        $source = new WorkdaySource(
            host: 'abcfinancial.wd5.myworkdayjobs.com',
            tenant: 'abcfinancial',
            site: 'ABCFinancialServices',
            companyName: 'ABC Fitness',
            locale: '',
        );

        $vacancies = collect($source->fetch())->all();

        $this->assertCount(1, $vacancies);
        $this->assertSame(
            'https://abcfinancial.wd5.myworkdayjobs.com/ABCFinancialServices/job/Brazil/Desenvolvedor-Backend-Jr_REQ-1604',
            $vacancies[0]['application_url']
        );
        $this->assertSame('ABC Fitness', $vacancies[0]['company']);
        $this->assertSame('Remoto', $vacancies[0]['work_model']);
    }

    public function test_it_filters_shared_workday_tenant_jobs_by_company_description(): void
    {
        $endpoint = 'https://visa.wd5.myworkdayjobs.com/wday/cxs/visa/Visa/jobs';
        $pismoDetail = 'https://visa.wd5.myworkdayjobs.com/wday/cxs/visa/Visa/job/BR---Remote---Brazil/Pismo-Engineer_REF1';
        $visaDetail = 'https://visa.wd5.myworkdayjobs.com/wday/cxs/visa/Visa/job/BR---Remote---Brazil/Visa-Engineer_REF2';

        Http::fake(function ($request) use ($endpoint, $pismoDetail, $visaDetail) {
            return match ($request->url()) {
                $endpoint => Http::response([
                    'total' => 2,
                    'jobPostings' => [
                        ['title' => 'Software Engineer', 'externalPath' => '/job/BR---Remote---Brazil/Pismo-Engineer_REF1', 'locationsText' => 'BR - Remote - Brazil'],
                        ['title' => 'Software Engineer', 'externalPath' => '/job/BR---Remote---Brazil/Visa-Engineer_REF2', 'locationsText' => 'BR - Remote - Brazil'],
                    ],
                ]),
                $pismoDetail => Http::response(['jobPostingInfo' => [
                    'title' => 'Software Engineer',
                    'jobDescription' => '<p>Build services for Pismo banking platform.</p>',
                    'startDate' => '2026-12-01',
                    'location' => 'BR - Remote - Brazil',
                    'remoteType' => 'Remote',
                    'jobReqId' => 'REF1',
                    'externalUrl' => 'https://visa.example/pismo/REF1',
                    'timeType' => 'full_time',
                ]]),
                $visaDetail => Http::response(['jobPostingInfo' => [
                    'title' => 'Software Engineer',
                    'jobDescription' => '<p>Build services for Visa payment platform.</p>',
                    'startDate' => '2026-12-01',
                    'location' => 'BR - Remote - Brazil',
                    'remoteType' => 'Remote',
                    'jobReqId' => 'REF2',
                    'externalUrl' => 'https://visa.example/REF2',
                    'timeType' => 'full_time',
                ]]),
                default => Http::response(['unexpected_url' => $request->url()], 500),
            };
        });

        $source = new WorkdaySource(
            host: 'visa.wd5.myworkdayjobs.com',
            tenant: 'visa',
            site: 'Visa',
            companyName: 'Pismo',
            locale: 'en-US',
            companyFilter: 'Pismo',
        );

        $vacancies = collect($source->fetch())->all();

        $this->assertCount(1, $vacancies);
        $this->assertSame('Pismo', $vacancies[0]['company']);
        $this->assertSame('REF1', $vacancies[0]['external_id']);
    }

    public function test_pismo_is_registered_with_its_verified_visa_workday_site(): void
    {
        $pismo = config('vacancy_sources.workday.companies.pismo');

        $this->assertSame('visa.wd5.myworkdayjobs.com', $pismo['host']);
        $this->assertSame('visa', $pismo['tenant']);
        $this->assertSame('Visa', $pismo['site']);
        $this->assertSame('en-US', $pismo['locale']);
        $this->assertSame('Pismo', $pismo['name']);
        $this->assertSame('Pismo', $pismo['company_filter']);
    }

    public function test_mars_is_registered_with_its_workday_external_site(): void
    {
        $mars = config('vacancy_sources.workday.companies.mars');

        $this->assertSame('mars.wd3.myworkdayjobs.com', $mars['host']);
        $this->assertSame('mars', $mars['tenant']);
        $this->assertSame('External', $mars['site']);
        $this->assertSame('pt-BR', $mars['locale']);
        $this->assertSame('Mars', $mars['name']);
    }

    public function test_avanade_is_registered_with_its_verified_workday_site(): void
    {
        $avanade = config('vacancy_sources.workday.companies.avanade');

        $this->assertSame('accenture.wd103.myworkdayjobs.com', $avanade['host']);
        $this->assertSame('accenture', $avanade['tenant']);
        $this->assertSame('AvanadeCareers', $avanade['site']);
        $this->assertSame('pt-BR', $avanade['locale']);
        $this->assertSame('Avanade', $avanade['name']);
    }

    public function test_johnson_and_johnson_is_registered_with_its_verified_workday_site(): void
    {
        $johnsonAndJohnson = config('vacancy_sources.workday.companies.johnson-and-johnson');

        $this->assertSame('jj.wd5.myworkdayjobs.com', $johnsonAndJohnson['host']);
        $this->assertSame('jj', $johnsonAndJohnson['tenant']);
        $this->assertSame('JJ', $johnsonAndJohnson['site']);
        $this->assertSame('en-US', $johnsonAndJohnson['locale']);
        $this->assertSame('Johnson & Johnson', $johnsonAndJohnson['name']);
    }


    public function test_edenred_is_registered_with_its_workday_career_site(): void
    {
        $edenred = config('vacancy_sources.workday.companies.edenred');

        $this->assertSame('wd3.myworkdaysite.com', $edenred['host']);
        $this->assertSame('edenpeople', $edenred['tenant']);
        $this->assertSame('Edenred_Careers', $edenred['site']);
        $this->assertSame('pt-BR', $edenred['locale']);
        $this->assertSame('Edenred', $edenred['name']);

        $sources = app(\App\Services\VacancySourceFactory::class)->all();
        $this->assertArrayHasKey('workday-edenpeople', $sources);
    }

    public function test_ge_aerospace_is_registered_with_its_verified_workday_site(): void
    {
        $geAerospace = config('vacancy_sources.workday.companies.ge-aerospace');

        $this->assertSame('geaerospace.wd5.myworkdayjobs.com', $geAerospace['host']);
        $this->assertSame('geaerospace', $geAerospace['tenant']);
        $this->assertSame('GE_ExternalSite', $geAerospace['site']);
        $this->assertSame('pt-BR', $geAerospace['locale']);
        $this->assertSame('GE Aerospace', $geAerospace['name']);

        $sources = app(\App\Services\VacancySourceFactory::class)->all();
        $this->assertArrayHasKey('workday-geaerospace', $sources);
    }
    public function test_ge_vernova_is_registered_with_its_verified_workday_site(): void
    {
        $geVernova = config('vacancy_sources.workday.companies.ge-vernova');

        $this->assertSame('gevernova.wd5.myworkdayjobs.com', $geVernova['host']);
        $this->assertSame('gevernova', $geVernova['tenant']);
        $this->assertSame('Vernova_ExternalSite', $geVernova['site']);
        $this->assertSame('pt-BR', $geVernova['locale']);
        $this->assertSame('GE Vernova', $geVernova['name']);

        $sources = app(\App\Services\VacancySourceFactory::class)->all();
        $this->assertArrayHasKey('workday-gevernova', $sources);
    }

    public function test_brinks_brasil_is_registered_with_its_verified_workday_site(): void
    {
        $brinks = config('vacancy_sources.workday.companies.brinks');

        $this->assertSame('brinks.wd5.myworkdayjobs.com', $brinks['host']);
        $this->assertSame('brinks', $brinks['tenant']);
        $this->assertSame('BrinksGlobalCareers', $brinks['site']);
        $this->assertSame('pt-BR', $brinks['locale']);
        $this->assertSame("Brink's Brasil", $brinks['name']);

        $sources = app(\App\Services\VacancySourceFactory::class)->all();
        $this->assertArrayHasKey('workday-brinks', $sources);
    }

    public function test_toyota_do_brasil_is_registered_with_its_verified_workday_site(): void
    {
        $toyota = config('vacancy_sources.workday.companies.toyota');

        $this->assertSame('toyota.wd503.myworkdayjobs.com', $toyota['host']);
        $this->assertSame('toyota', $toyota['tenant']);
        $this->assertSame('TLAC', $toyota['site']);
        $this->assertSame('pt-BR', $toyota['locale']);
        $this->assertSame('Toyota do Brasil', $toyota['name']);

        $sources = app(\App\Services\VacancySourceFactory::class)->all();
        $this->assertArrayHasKey('workday-toyota', $sources);
    }

}
