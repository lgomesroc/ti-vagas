<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureWelcomeAccepted;
use App\Models\Vacancy;
use App\Support\OutboundLink;
use Tests\TestCase;

class OutboundLinkTest extends TestCase
{
    private const TAG = 'utm_source=ti-vagas.lucianorocha.dev.br';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.url' => 'https://ti-vagas.lucianorocha.dev.br',
            'app.outbound_utm' => 'ti-vagas.lucianorocha.dev.br',
        ]);
    }

    public function test_external_links_receive_the_utm_parameter(): void
    {
        $this->assertSame('https://claude.com/?' . self::TAG, OutboundLink::tag('https://claude.com/'));
    }

    public function test_existing_query_and_fragment_are_preserved(): void
    {
        $this->assertSame(
            'https://example.com/jobs?a.b=1&id=2&id=3&' . self::TAG . '#apply',
            OutboundLink::tag('https://example.com/jobs?a.b=1&id=2&id=3#apply'),
        );
    }

    public function test_previous_utm_is_replaced(): void
    {
        $this->assertSame(
            'https://example.com/?utm_medium=x&' . self::TAG,
            OutboundLink::tag('https://example.com/?utm_source=other&utm_medium=x'),
        );
    }

    public function test_internal_and_non_web_links_are_not_changed(): void
    {
        foreach ([
            'https://ti-vagas.lucianorocha.dev.br/vagas/1',
            '/vagas/1',
            '#termos',
            'mailto:vagas@example.com',
            'tel:+5521999999999',
        ] as $url) {
            $this->assertSame($url, OutboundLink::tag($url));
        }
    }

    public function test_empty_configuration_disables_tagging(): void
    {
        config(['app.outbound_utm' => '']);

        $this->assertSame('https://example.com/', OutboundLink::tag('https://example.com/'));
    }

    public function test_vacancy_page_renders_the_tagged_application_link(): void
    {
        $vacancy = new Vacancy([
            'title' => 'Desenvolvedor PHP Júnior',
            'company' => 'Empresa',
            'description' => 'Desenvolvimento backend.',
            'application_url' => 'https://example.com/candidatar?id=7',
            'original_published_at' => now()->subDay(),
        ]);
        $vacancy->id = 1;

        // Os links de candidatura só aparecem para quem aceitou os termos.
        request()->cookies->set(EnsureWelcomeAccepted::TERMS_COOKIE, EnsureWelcomeAccepted::TERMS_VERSION);

        $html = view('vacancies.show', ['vacancy' => $vacancy])->render();

        $this->assertStringContainsString('href="https://example.com/candidatar?id=7&amp;' . self::TAG . '"', $html);
    }
}
