<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureWelcomeAccepted;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicVacancyAccessTest extends TestCase
{
    use RefreshDatabase;

    private const GOOGLEBOT = 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)';

    private function createVacancy(array $attributes = []): Vacancy
    {
        return Vacancy::create(array_merge([
            'title' => 'Desenvolvedor PHP Junior',
            'company' => 'Empresa de Testes',
            'description' => 'Vaga para desenvolvedor PHP junior com conhecimentos em Laravel.',
            'location' => 'Remoto - Brasil',
            'work_model' => 'Remoto',
            'application_url' => 'https://empresa.example/candidatar',
            'application_email' => 'rh@empresa.example',
            'source' => 'test',
            'external_id' => uniqid('vacancy-', true),
            'original_published_at' => now()->subDays(5),
            'collected_at' => now(),
        ], $attributes));
    }

    private function accepted(): static
    {
        return $this->withCookie(EnsureWelcomeAccepted::TERMS_COOKIE, EnsureWelcomeAccepted::TERMS_VERSION);
    }

    public function test_googlebot_reads_the_listing_and_the_vacancy_without_redirect(): void
    {
        $vacancy = $this->createVacancy();

        $this->get('/', ['User-Agent' => self::GOOGLEBOT])
            ->assertOk()
            ->assertSee($vacancy->title)
            ->assertSee(route('vacancies.show', $vacancy));

        $this->get('/vagas/' . $vacancy->id, ['User-Agent' => self::GOOGLEBOT])
            ->assertOk()
            ->assertSee($vacancy->title)
            ->assertSee('conhecimentos em Laravel')
            ->assertDontSee('noindex');
    }

    public function test_reading_does_not_count_as_accepting_the_terms(): void
    {
        $vacancy = $this->createVacancy();

        $this->get(route('vacancies.show', $vacancy))
            ->assertOk()
            ->assertCookieMissing(EnsureWelcomeAccepted::TERMS_COOKIE)
            ->assertSessionMissing(EnsureWelcomeAccepted::TERMS_SESSION_KEY)
            ->assertSessionMissing('location_mode');
    }

    public function test_the_notice_is_shown_and_protected_features_are_withheld_before_acceptance(): void
    {
        config(['app.google_analytics_id' => 'G-TEST123456']);
        $vacancy = $this->createVacancy();

        $this->get(route('vacancies.show', $vacancy))
            ->assertOk()
            ->assertSee('id="aviso-termos"', false)
            ->assertSee('name="return_vacancy" value="' . $vacancy->id . '"', false)
            ->assertSee('Aceite os termos para se candidatar')
            ->assertDontSee('empresa.example')
            ->assertDontSee(route('applications.from-vacancy', $vacancy))
            ->assertDontSee('id="push-toggle"', false)
            ->assertDontSee('id="location-refresh"', false)
            ->assertDontSee('Preferências de cookies')
            ->assertDontSee('pagead2.googlesyndication.com');

        $this->get(route('vacancies.index'))
            ->assertOk()
            ->assertSee('id="aviso-termos"', false)
            ->assertDontSee('data-location-request', false);
    }

    public function test_after_acceptance_the_notice_disappears_and_the_features_return(): void
    {
        $vacancy = $this->createVacancy();

        $this->accepted()->get(route('vacancies.show', $vacancy))
            ->assertOk()
            ->assertDontSee('id="aviso-termos"', false)
            ->assertSee('empresa.example/candidatar')
            ->assertSee('rh@empresa.example')
            ->assertSee(route('applications.from-vacancy', $vacancy))
            ->assertSee('id="location-refresh"', false)
            ->assertSessionHas('location_mode', 'limited');
    }

    public function test_protected_actions_still_require_acceptance(): void
    {
        $vacancy = $this->createVacancy();

        foreach ([
            ['get', route('applications.index')],
            ['get', route('applications.create')],
            ['post', route('applications.store')],
            ['post', route('applications.from-vacancy', $vacancy)],
            ['get', route('integrations.index')],
            ['post', route('push.subscribe')],
            ['delete', route('push.unsubscribe')],
            ['post', route('location.refresh')],
            ['post', route('location.disable')],
        ] as [$method, $url]) {
            $this->{$method}($url)->assertRedirect(route('welcome'));
        }

        $this->assertDatabaseCount('job_applications', 0);
        $this->assertDatabaseCount('workspaces', 0);
    }

    public function test_accepting_from_a_vacancy_returns_to_it(): void
    {
        $vacancy = $this->createVacancy();

        $this->post(route('welcome.accept'), ['terms' => '1', 'return_vacancy' => (string) $vacancy->id])
            ->assertRedirect(route('vacancies.show', $vacancy))
            ->assertCookie(EnsureWelcomeAccepted::TERMS_COOKIE);
    }

    public function test_the_return_field_cannot_redirect_elsewhere(): void
    {
        foreach (['https://evil.example', '//evil.example', '1/../../x', ['1']] as $value) {
            $this->post(route('welcome.accept'), ['terms' => '1', 'return_vacancy' => $value])
                ->assertRedirect(route('vacancies.index'));
        }
    }

    public function test_unavailable_and_regional_vacancies_stay_hidden_from_anonymous_visitors(): void
    {
        $expired = $this->createVacancy();
        $expired->forceFill(['availability_status' => 'expired'])->save();
        $onSite = $this->createVacancy(['work_model' => 'Presencial', 'location' => 'São Paulo/SP']);

        $this->get(route('vacancies.show', $expired))->assertNotFound();
        $this->get(route('vacancies.show', $onSite))->assertNotFound();
    }
}
