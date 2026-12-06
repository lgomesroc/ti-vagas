<?php

namespace Tests\Feature;

use App\Services\VacancyLocationFilter;
use App\Sources\TrakstarHireGlobalSource;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TrakstarHireGlobalSourceTest extends TestCase
{
    private const FEED_URL = 'https://cheesecakelabs.hire.trakstar.com/jobfeeds/cheesecakelabs';

    public function test_it_imports_brazilian_jobs_from_the_public_trakstar_rss_feed(): void
    {
        Http::fake([
            self::FEED_URL => Http::response($this->feed(), 200, [
                'Content-Type' => 'application/rss+xml',
            ]),
        ]);

        $source = new TrakstarHireGlobalSource(
            companies: [
                'cheesecakelabs' => [
                    'name' => 'Cheesecake Labs',
                    'feed_url' => self::FEED_URL,
                ],
            ],
            locationFilter: new VacancyLocationFilter(),
        );

        $vacancies = $source->fetch();

        $this->assertSame('trakstar-hire-global', $source->name());
        $this->assertCount(1, $vacancies);
        $this->assertSame('Desenvolvedor PHP Júnior', $vacancies[0]['title']);
        $this->assertSame('Cheesecake Labs', $vacancies[0]['company']);
        $this->assertSame('São Paulo, SP, Brazil', $vacancies[0]['location']);
        $this->assertSame('Remoto', $vacancies[0]['work_model']);
        $this->assertSame('Tempo integral', $vacancies[0]['employment_type']);
        $this->assertSame(
            'https://cheesecakelabs.hire.trakstar.com/jobs/job-123',
            $vacancies[0]['application_url']
        );
        $this->assertSame(
            'cheesecakelabs:job-123',
            $vacancies[0]['external_id']
        );
        $this->assertSame(
            '2026-12-04T00:00:00+00:00',
            $vacancies[0]['original_published_at']
        );
    }

    public function test_it_ignores_jobs_outside_brazil(): void
    {
        Http::fake([
            self::FEED_URL => Http::response($this->feed(
                city: 'Lisbon',
                state: '',
                country: 'Portugal',
                title: 'Software Engineer',
                location: 'Lisbon, Portugal',
            ), 200),
        ]);

        $source = new TrakstarHireGlobalSource([
            'cheesecakelabs' => [
                'name' => 'Cheesecake Labs',
                'feed_url' => self::FEED_URL,
            ],
        ]);

        $this->assertCount(0, $source->fetch());
    }

    public function test_it_does_not_import_jobs_without_original_publication_date(): void
    {
        Http::fake([
            self::FEED_URL => Http::response($this->feed(pubDate: ''), 200),
        ]);

        $source = new TrakstarHireGlobalSource([
            'cheesecakelabs' => [
                'name' => 'Cheesecake Labs',
                'feed_url' => self::FEED_URL,
            ],
        ]);

        $this->assertCount(0, $source->fetch());
    }

    public function test_factory_registers_the_global_trakstar_hire_source(): void
    {
        $factory = app(\App\Services\VacancySourceFactory::class);

        $this->assertArrayHasKey('trakstar-hire-global', $factory->all());
    }

    public function test_it_continues_with_other_tenants_when_one_feed_fails(): void
    {
        $secondFeed = 'https://example.hire.trakstar.com/jobfeeds/example';

        Http::fake([
            self::FEED_URL => Http::response('Unavailable', 503),
            $secondFeed => Http::response($this->feed(
                url: 'https://example.hire.trakstar.com/jobs/job-456',
            ), 200),
        ]);

        $source = new TrakstarHireGlobalSource([
            'cheesecakelabs' => [
                'name' => 'Cheesecake Labs',
                'feed_url' => self::FEED_URL,
            ],
            'example' => [
                'name' => 'Empresa Exemplo',
                'feed_url' => $secondFeed,
            ],
        ]);

        $vacancies = $source->fetch();

        $this->assertCount(1, $vacancies);
        $this->assertSame('Empresa Exemplo', $vacancies[0]['company']);
        $this->assertSame('example:job-456', $vacancies[0]['external_id']);
    }

    private function feed(
        string $city = 'São Paulo',
        string $state = 'SP',
        string $country = 'Brazil',
        string $title = 'Desenvolvedor PHP Júnior',
        string $location = 'Remote - Brazil',
        string $url = 'https://cheesecakelabs.hire.trakstar.com/jobs/job-123',
        string $pubDate = 'Fri, 04 Dec 2026 00:00:00 +0530',
    ): string {
        return '<?xml version="1.0" encoding="UTF-8"?>'
            . '<rss version="2.0" xmlns:job="https://www.recruiterbox.com/rss">'
            . '<channel><title>Jobs at Cheesecake Labs</title><item>'
            . '<title>' . htmlspecialchars($title, ENT_XML1) . '</title>'
            . '<description><![CDATA[<p>Atuação com PHP e Laravel. ' . $location . '</p>]]></description>'
            . '<link>' . htmlspecialchars($url, ENT_XML1) . '</link>'
            . '<guid>job-123</guid>'
            . ($pubDate !== '' ? '<pubDate>' . $pubDate . '</pubDate>' : '')
            . '<job:locationCity>' . htmlspecialchars($city, ENT_XML1) . '</job:locationCity>'
            . '<job:locationState>' . htmlspecialchars($state, ENT_XML1) . '</job:locationState>'
            . '<job:locationCountry>' . htmlspecialchars($country, ENT_XML1) . '</job:locationCountry>'
            . '<job:positionType>full_time</job:positionType>'
            . '<job:team>Engineering</job:team>'
            . '</item></channel></rss>';
    }
}
