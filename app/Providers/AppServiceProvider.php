<?php

namespace App\Providers;

use App\Services\Geo\MunicipalityDirectory;
use App\Services\Network\AbuseTracker;
use App\Services\Network\Detectors\AbuseIpDbDetector;
use App\Services\Network\Detectors\ListDetector;
use App\Services\Network\IpListStore;
use App\Services\Network\IpRangeSet;
use App\Services\Network\NetworkClassifier;
use App\Services\Network\NetworkPolicy;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(MunicipalityDirectory::class);

        $this->registerNetworkSecurity();
    }

    /**
     * Detecção de VPN, proxy, Tor, datacenter e redes abusivas.
     */
    private function registerNetworkSecurity(): void
    {
        $this->app->singleton(IpListStore::class, fn ($app): IpListStore => new IpListStore(
            $app->make('cache.store'),
            (string) config('network_security.storage_path'),
            (int) config('network_security.local_ttl_seconds', 900),
        ));

        $this->app->singleton(NetworkPolicy::class, fn (): NetworkPolicy => new NetworkPolicy(
            (array) config('network_security.actions', [])
        ));

        $this->app->singleton(AbuseTracker::class, fn (): AbuseTracker => new AbuseTracker(
            (array) config('network_security.behavior', [])
        ));

        $this->app->singleton(AbuseIpDbDetector::class, fn (): AbuseIpDbDetector => new AbuseIpDbDetector(
            config('network_security.abuseipdb.key'),
            (int) config('network_security.abuseipdb.daily_limit', 900),
            (int) config('network_security.abuseipdb.min_score', 75),
            (int) config('network_security.abuseipdb.cache_hours', 24),
        ));

        $this->app->singleton(NetworkClassifier::class, fn ($app): NetworkClassifier => new NetworkClassifier(
            [
                new ListDetector(
                    $app->make(IpListStore::class),
                    (array) config('network_security.sources', [])
                ),
                $app->make(AbuseIpDbDetector::class),
            ],
            $app->make(NetworkPolicy::class),
            IpRangeSet::fromEntries((array) config('network_security.allowlist', [])),
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.force_https')) {
            // Links, formulários e a URL canônica nunca saem como http.
            URL::forceScheme('https');

            $url = (string) config('app.url');
            if (str_starts_with(strtolower($url), 'http://')) {
                config(['app.url' => 'https://' . substr($url, 7)]);
            }
        }

        // O link enviado por e-mail usa só o domínio configurado: o Host da
        // requisição (ou X-Forwarded-Host) pode ser escolhido por um atacante.
        ResetPassword::createUrlUsing(fn ($user, string $token): string => rtrim((string) config('app.url'), '/')
            .route('password.reset', ['token' => $token, 'email' => $user->getEmailForPasswordReset()], false));

        // Aceite dos termos e confirmação de cookies: uso humano, poucas vezes.
        RateLimiter::for('welcome', fn (Request $request): Limit => Limit::perMinute(20)
            ->by('welcome:' . $request->ip()));

        // O aparelho sincroniza a inscrição a cada página aberta.
        RateLimiter::for('push', fn (Request $request): Limit => Limit::perMinute(30)
            ->by('push:' . $request->ip()));
    }
}
