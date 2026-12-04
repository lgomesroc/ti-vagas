<?php

namespace Tests\Feature;

use App\Sources\WorkdaySource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WorkdaySourceTest extends TestCase
{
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

}
