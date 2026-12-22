<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureWelcomeAccepted;
use App\Models\Vacancy;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    private const BASE = 'https://ti-vagas.lucianorocha.dev.br';

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => self::BASE, 'hidden_vacancies.ids' => []]);
    }

    private function createVacancy(array $attributes = [], string $status = 'active'): Vacancy
    {
        $vacancy = Vacancy::create(array_merge([
            'title' => 'Desenvolvedor PHP Junior',
            'company' => 'Empresa de Testes',
            'description' => 'Vaga para desenvolvedor PHP junior com conhecimentos em Laravel.',
            'location' => 'Remoto - Brasil',
            'work_model' => 'Remoto',
            'application_url' => 'https://example.com/candidatar?token=segredo',
            'source' => 'test',
            'external_id' => uniqid('vacancy-', true),
            'original_published_at' => now()->subDays(5),
            'collected_at' => now(),
        ], $attributes));

        $vacancy->forceFill(['availability_status' => $status])->save();

        return $vacancy;
    }

    private function vacancyUrl(Vacancy $vacancy): string
    {
        return self::BASE . '/vagas/' . $vacancy->id;
    }

    private function parse(TestResponse $response): DOMDocument
    {
        $document = new DOMDocument();

        $this->assertTrue($document->loadXML($response->getContent()), 'XML inválido.');

        return $document;
    }

    /** @return list<string> */
    private function locations(string $path = '/sitemap.xml'): array
    {
        $document = $this->parse($this->get($path)->assertOk());
        $xpath = new DOMXPath($document);
        $xpath->registerNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        return array_map(
            static fn ($node): string => $node->textContent,
            iterator_to_array($xpath->query('/*/*/s:loc'))
        );
    }

    public function test_it_returns_valid_xml_without_terms_acceptance_session_or_cookies(): void
    {
        $response = $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $this->assertCount(0, $response->headers->getCookies());

        $root = $this->parse($response)->documentElement;
        $this->assertSame('urlset', $root->localName);
        $this->assertSame('http://www.sitemaps.org/schemas/sitemap/0.9', $root->namespaceURI);
        $this->assertStringNotContainsString('lastmod', $response->getContent());
    }

    public function test_without_eligible_vacancies_only_public_pages_are_listed(): void
    {
        $this->assertSame([self::BASE . '/', self::BASE . '/boas-vindas'], $this->locations());
    }

    public function test_open_vacancies_appear_including_unconfirmed_suspects(): void
    {
        $active = $this->createVacancy();
        $suspect = $this->createVacancy([], 'suspect');

        $locations = $this->locations();

        $this->assertContains($this->vacancyUrl($active), $locations);
        $this->assertContains($this->vacancyUrl($suspect), $locations);
    }

    public function test_every_listed_vacancy_opens_for_an_anonymous_visitor(): void
    {
        $vacancy = $this->createVacancy();

        $this->assertContains($this->vacancyUrl($vacancy), $this->locations());

        $this->withCookie(EnsureWelcomeAccepted::TERMS_COOKIE, EnsureWelcomeAccepted::TERMS_VERSION)
            ->get('/vagas/' . $vacancy->id)
            ->assertOk();
    }

    public function test_closed_expired_and_unavailable_vacancies_do_not_appear(): void
    {
        $unavailable = [
            'expirada' => $this->createVacancy([], 'expired'),
            'antiga' => $this->createVacancy(['original_published_at' => now()->subDays(61)]),
            'futura' => $this->createVacancy(['original_published_at' => now()->addDay()]),
            'encerrada no texto' => $this->createVacancy(['description' => 'Esta vaga foi encerrada.']),
            'fora do escopo' => $this->createVacancy(['title' => 'Desenvolvedor PHP Senior']),
            'presencial' => $this->createVacancy(['work_model' => 'Presencial', 'location' => 'São Paulo/SP']),
            'retirada' => $this->createVacancy(),
        ];
        config(['hidden_vacancies.ids' => [$unavailable['retirada']->id]]);

        $locations = $this->locations();

        foreach ($unavailable as $reason => $vacancy) {
            $this->assertNotContains($this->vacancyUrl($vacancy), $locations, $reason);
        }
    }

    public function test_urls_are_absolute_https_on_the_configured_domain_and_never_private(): void
    {
        config(['app.url' => 'http://ti-vagas.lucianorocha.dev.br/']);
        $this->createVacancy();

        $locations = $this->locations('http://host-forjado.example/sitemap.xml?token=abc');

        $this->assertCount(3, $locations);

        foreach ($locations as $location) {
            $this->assertMatchesRegularExpression(
                '#^https://ti-vagas\.lucianorocha\.dev\.br/(|boas-vindas|vagas/\d+)$#',
                $location
            );
        }
    }

    public function test_special_characters_are_escaped_and_vacancy_data_is_not_exposed(): void
    {
        config(['app.url' => 'https://example.test/a&b<c>"d\'']);
        $this->createVacancy([
            'title' => 'Desenvolvedor PHP Junior <API> & "Web"',
            'company' => "D'Ávila & Filhos <Tech>",
            'application_email' => 'rh@example.com',
        ]);

        $response = $this->get('/sitemap.xml');

        $this->assertStringContainsString('a&amp;b&lt;c&gt;', $response->getContent());
        $this->assertStringNotContainsString('Filhos', $response->getContent());
        $this->assertStringNotContainsString('rh@example.com', $response->getContent());
        $this->assertStringNotContainsString('segredo', $response->getContent());
        $this->assertContains('https://example.test/a&b<c>"d\'/boas-vindas', $this->locations());
    }

    public function test_large_sitemaps_are_split_behind_a_sitemap_index(): void
    {
        config(['sitemap.max_urls_per_file' => 2]);
        $vacancies = [$this->createVacancy(), $this->createVacancy(), $this->createVacancy()];

        $this->assertSame('sitemapindex', $this->parse($this->get('/sitemap.xml'))->documentElement->localName);
        $this->assertSame(
            [1 => self::BASE . '/sitemaps/1.xml', 2 => self::BASE . '/sitemaps/2.xml', 3 => self::BASE . '/sitemaps/3.xml'],
            array_combine([1, 2, 3], $this->locations())
        );

        $all = [];

        foreach ([1, 2, 3] as $page) {
            $locations = $this->locations("/sitemaps/{$page}.xml");
            $this->assertLessThanOrEqual(2, count($locations));
            array_push($all, ...$locations);
        }

        $this->assertEqualsCanonicalizing(
            [self::BASE . '/', self::BASE . '/boas-vindas', ...array_map($this->vacancyUrl(...), $vacancies)],
            $all
        );
        $this->get('/sitemaps/4.xml')->assertNotFound();
        $this->get('/sitemaps/0.xml')->assertNotFound();
    }

    public function test_split_files_do_not_exist_while_everything_fits_in_one(): void
    {
        $this->get('/sitemaps/1.xml')->assertNotFound();
    }

    public function test_robots_txt_allows_crawling_and_announces_the_sitemap(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertMatchesRegularExpression('/^Disallow:[ \t]*\r?$/m', $robots);
        $this->assertStringContainsString('Sitemap: ' . self::BASE . '/sitemap.xml', $robots);
    }
}
