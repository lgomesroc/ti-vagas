<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureWelcomeAccepted;
use App\Models\PushSubscription;
use App\Models\Vacancy;
use App\Services\Push\Base64Url;
use App\Services\Push\EcKeys;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\BuildsVerifiedLocationSession;
use Tests\Concerns\SeedsGeography;
use Tests\TestCase;

class PushNotificationTest extends TestCase
{
    use BuildsVerifiedLocationSession;
    use RefreshDatabase;
    use SeedsGeography;

    private const ENDPOINT = 'https://fcm.googleapis.com/fcm/send/device-1';

    protected function setUp(): void
    {
        parent::setUp();

        $keys = EcKeys::generate();
        config([
            'webpush.public_key' => Base64Url::encode($keys['public']),
            'webpush.private_key' => Base64Url::encode($keys['private']),
            'webpush.subject' => 'mailto:teste@example.com',
        ]);
        Http::preventStrayRequests();
    }

    private function accepted(array $extra = []): static
    {
        return $this->withSession(['terms_accepted_version' => EnsureWelcomeAccepted::TERMS_VERSION, 'location_mode' => 'limited', ...$extra]);
    }

    private function body(string $endpoint = self::ENDPOINT, array $extra = []): array
    {
        return [
            'endpoint' => $endpoint,
            'keys' => ['p256dh' => Base64Url::encode(EcKeys::generate()['public']), 'auth' => Base64Url::encode(random_bytes(16))],
            ...$extra,
        ];
    }

    private function subscription(array $attributes = [], string $endpoint = self::ENDPOINT): PushSubscription
    {
        $body = $this->body($endpoint);
        $subscription = PushSubscription::query()->create([
            'endpoint_hash' => PushSubscription::hashEndpoint($endpoint),
            'endpoint' => $endpoint,
            'public_key' => $body['keys']['p256dh'],
            'auth_token' => $body['keys']['auth'],
            ...$attributes,
        ]);
        $subscription->forceFill(['created_at' => now()->subDay()])->save();

        return $subscription;
    }

    private function vacancy(array $attributes = [], array $forced = []): Vacancy
    {
        static $number = 0;
        $number++;

        $vacancy = Vacancy::query()->create([
            'title' => 'Desenvolvedor PHP Júnior',
            'company' => 'Empresa '.$number,
            'description' => 'Desenvolvimento de aplicações web.',
            'location' => 'Remoto - Brasil',
            'work_model' => 'Remoto',
            'application_url' => 'https://example.com/vaga/'.$number,
            'source' => 'teste',
            'external_id' => 'push-'.$number,
            'original_published_at' => now()->subHours(3),
            'collected_at' => now(),
            ...$attributes,
        ]);

        if ($forced !== []) {
            $vacancy->forceFill($forced)->save();
        }

        return $vacancy;
    }

    private function deliveries(): int
    {
        return DB::table('push_deliveries')->count();
    }

    public function test_subscribes_and_stores_secrets_encrypted(): void
    {
        $this->accepted()->postJson(route('push.subscribe'), $this->body())
            ->assertCreated()->assertJson(['subscribed' => true, 'regional' => false]);

        $row = DB::table('push_subscriptions')->first();
        $this->assertStringNotContainsString('fcm.googleapis.com', $row->endpoint);
        $this->assertSame(self::ENDPOINT, PushSubscription::query()->first()->endpoint);
    }

    public function test_subscribing_again_does_not_duplicate(): void
    {
        $this->accepted()->postJson(route('push.subscribe'), $this->body())->assertCreated();
        $this->accepted()->postJson(route('push.subscribe'), $this->body())->assertOk();

        $this->assertSame(1, PushSubscription::query()->count());
    }

    public function test_cancels_the_subscription(): void
    {
        $this->subscription();

        $this->accepted()->deleteJson(route('push.unsubscribe'), ['endpoint' => self::ENDPOINT])->assertOk();

        $this->assertSame(0, PushSubscription::query()->count());
    }

    public function test_rejects_untrusted_endpoints_and_bad_keys(): void
    {
        foreach ([
            'http://fcm.googleapis.com/x', 'https://127.0.0.1/x', 'https://evil.example/x',
            'https://fcm.googleapis.com.evil.example/x', 'https://user@fcm.googleapis.com/x', 'https://fcm.googleapis.com:8443/x',
        ] as $endpoint) {
            $this->accepted()->postJson(route('push.subscribe'), $this->body($endpoint))->assertUnprocessable();
        }

        $body = $this->body();
        $body['keys']['p256dh'] = Base64Url::encode("\x04".random_bytes(64));
        $this->accepted()->postJson(route('push.subscribe'), $body)->assertUnprocessable();

        $this->assertSame(0, PushSubscription::query()->count());
    }

    public function test_requires_terms_and_configuration(): void
    {
        $this->postJson(route('push.subscribe'), $this->body())->assertRedirect(route('welcome'));

        config(['webpush.private_key' => null]);
        $this->accepted()->postJson(route('push.subscribe'), $this->body())->assertStatus(503);
        $this->accepted()->get(route('vacancies.index'))->assertOk()->assertDontSee('id="push-toggle"', false);
        $this->artisan('push:send')->assertSuccessful();
    }

    public function test_page_offers_the_button_without_exposing_the_private_key(): void
    {
        $this->accepted()->get(route('vacancies.index'))
            ->assertOk()
            ->assertSee('id="push-toggle"', false)
            ->assertSee(config('webpush.public_key'))
            ->assertDontSee(config('webpush.private_key'));
    }

    public function test_region_comes_only_from_the_verified_session(): void
    {
        $this->seedGeography();
        $niteroi = $this->ibge('Niterói', 'RJ');

        $this->accepted()->postJson(route('push.subscribe'), $this->body(extra: ['ibge_municipality_code' => $niteroi]))->assertCreated();
        $this->assertNull(PushSubscription::query()->first()->ibge_municipality_code);

        $this->accepted($this->verifiedLocationSession($niteroi))->postJson(route('push.subscribe'), $this->body())->assertOk();
        $this->assertSame($niteroi, PushSubscription::query()->first()->ibge_municipality_code);

        // Sessão nova sem posição mantém a região; permissão bloqueada apaga.
        $this->flushSession();
        $this->accepted()->postJson(route('push.subscribe'), $this->body())->assertOk();
        $this->assertSame($niteroi, PushSubscription::query()->first()->ibge_municipality_code);
        $this->accepted()->postJson(route('push.subscribe'), $this->body(extra: ['location_denied' => true]))->assertOk();
        $this->assertNull(PushSubscription::query()->first()->ibge_municipality_code);
    }

    public function test_groups_new_vacancies_into_one_notification_and_never_repeats(): void
    {
        Http::fake(['fcm.googleapis.com/*' => Http::response('', 201)]);
        $this->subscription();
        for ($i = 0; $i < 5; $i++) {
            $this->vacancy();
        }

        $this->artisan('push:send')->expectsOutputToContain('Enviadas: 1 (5 vagas)')->assertSuccessful();
        $this->travel(7)->hours();
        $this->artisan('push:send')->expectsOutputToContain('Enviadas: 0')->assertSuccessful();

        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => $request->hasHeader('Content-Encoding', 'aes128gcm')
            && str_starts_with($request->header('Authorization')[0], 'vapid t='));
        $this->assertSame(5, $this->deliveries());
    }

    public function test_respects_the_minimum_interval_and_groups_what_accumulated(): void
    {
        Http::fake(['*' => Http::response('', 201)]);
        $this->subscription();
        $this->vacancy();
        $this->artisan('push:send')->assertSuccessful();

        $this->vacancy();
        $this->vacancy();
        $this->artisan('push:send')->assertSuccessful();
        Http::assertSentCount(1);

        $this->travel(7)->hours();
        $this->artisan('push:send')->expectsOutputToContain('Enviadas: 1 (2 vagas)')->assertSuccessful();
    }

    public function test_only_new_active_and_eligible_vacancies_are_notified(): void
    {
        Http::fake(['*' => Http::response('', 201)]);
        $this->subscription();

        $this->vacancy(['original_published_at' => now()->subDays(20)]); // antiga, recém-importada
        $this->vacancy(forced: ['created_at' => now()->subDays(3)]); // importada antes da janela
        $this->vacancy(forced: ['created_at' => now()->subDays(2)->addHour()]); // anterior à inscrição
        $this->vacancy(forced: ['availability_status' => 'expired']);
        foreach (['Estágio em Desenvolvimento', 'Trainee Desenvolvedor', 'Desenvolvedor Pleno', 'Desenvolvedor Sênior', 'Analista de Marketing'] as $title) {
            $this->vacancy(['title' => $title]);
        }

        $this->artisan('push:send')->expectsOutputToContain('Enviadas: 0')->assertSuccessful();
        Http::assertNothingSent();

        $this->vacancy(['title' => 'Analista de Suporte Técnico Júnior']);
        $this->vacancy(['title' => 'Analista de Infraestrutura Júnior']);
        $this->artisan('push:send')->expectsOutputToContain('Enviadas: 1 (2 vagas)')->assertSuccessful();
    }

    public function test_local_vacancies_only_reach_subscribers_in_the_region(): void
    {
        $this->seedGeography();
        Http::fake(['*' => Http::response('', 201)]);
        $niteroi = $this->subscription(['ibge_municipality_code' => $this->ibge('Niterói', 'RJ'), 'location_confirmed_at' => now()], self::ENDPOINT.'-rj');
        $this->subscription(['ibge_municipality_code' => $this->ibge('Porto Alegre', 'RS'), 'location_confirmed_at' => now()], self::ENDPOINT.'-rs');
        $this->subscription([], self::ENDPOINT.'-sem-regiao');
        $this->subscription(['ibge_municipality_code' => $this->ibge('Niterói', 'RJ'), 'location_confirmed_at' => now()->subDays(31)], self::ENDPOINT.'-antiga');

        foreach (['Presencial', 'Híbrido'] as $model) {
            $this->vacancy([
                'work_model' => $model,
                'title' => "Desenvolvedor Júnior {$model}",
                'location' => 'Rio de Janeiro - RJ',
                'city' => 'Rio de Janeiro',
                'state_code' => 'RJ',
                'ibge_municipality_code' => $this->ibge('Rio de Janeiro', 'RJ'),
            ]);
        }

        $this->artisan('push:send')->expectsOutputToContain('Enviadas: 1 (2 vagas)')->assertSuccessful();

        $this->assertSame([$niteroi->id], DB::table('push_deliveries')->distinct()->pluck('push_subscription_id')->all());
    }

    public function test_removes_expired_and_gone_subscriptions(): void
    {
        Http::fake(['*' => Http::response('', 410)]);
        $this->subscription(['expires_at' => now()->subMinute()], self::ENDPOINT.'-velha');
        $this->subscription();
        $this->vacancy();

        $this->artisan('push:send')->expectsOutputToContain('expiradas removidas: 2')->assertSuccessful();

        $this->assertSame(0, PushSubscription::query()->count());
    }

    public function test_temporary_failure_is_reported_and_retried(): void
    {
        Http::fakeSequence()->push('', 500)->push('', 201);
        $this->subscription();
        $this->vacancy();

        $this->artisan('push:send')->assertFailed();
        $this->assertSame(0, $this->deliveries());
        $this->assertNull(PushSubscription::query()->first()->last_notified_at);

        $this->artisan('push:send')->assertSuccessful();
        $this->assertSame(1, $this->deliveries());
    }

    public function test_analytics_markup_and_consent(): void
    {
        config(['app.google_analytics_id' => 'G-TEST123456']);
        $vacancy = $this->vacancy();

        $this->accepted(['optional_cookies_choice' => 'accepted'])->get(route('vacancies.show', $vacancy))
            ->assertOk()
            ->assertSee('data-ti-view="view_vacancy"', false)
            ->assertSee('data-ti-click="apply_click"', false)
            ->assertSee('googletagmanager.com')
            ->assertSee('page_location: tiCleanUrl', false);

        $this->flushSession();
        $this->accepted(['optional_cookies_choice' => 'rejected'])->get(route('vacancies.index', ['q' => 'php']))
            ->assertOk()
            ->assertSee('data-ti-view="search_filter"', false)
            // GA4 is an essential cookie: it loads and stays granted even when optional cookies are rejected.
            ->assertSee('googletagmanager.com')
            ->assertSee("analytics_storage: 'granted'", false)
            ->assertSee("ad_storage: 'denied'", false)
            ->assertDontSee('pagead2.googlesyndication.com');

        config(['app.google_analytics_id' => null]);
        $this->accepted(['optional_cookies_choice' => 'accepted'])->get(route('vacancies.index'))
            ->assertOk()->assertDontSee('googletagmanager.com');
    }
}
