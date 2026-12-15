<?php

namespace App\Integrations\GitHub;

use App\Integrations\Exceptions\IntegrationException;
use App\Integrations\Exceptions\ReauthorizationRequiredException;
use App\Models\IntegrationConnection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/** Authorization Code Flow (com PKCE) para OAuth App e GitHub App. */
class GitHubOAuth
{
    public const OAUTH_APP = 'oauth_app';

    public const GITHUB_APP = 'github_app';

    /** @return list<string> */
    public function enabledTypes(): array
    {
        return array_values(array_filter(
            [self::OAUTH_APP, self::GITHUB_APP],
            fn (string $type): bool => filled(config("integrations.github.$type.client_id"))
                && filled(config("integrations.github.$type.client_secret")),
        ));
    }

    public function redirectUri(): string
    {
        return config('integrations.github.redirect_uri') ?: route('integrations.github.callback');
    }

    public function authorizationUrl(string $type, string $state, string $codeVerifier): string
    {
        $query = [
            'client_id' => config("integrations.github.$type.client_id"),
            'redirect_uri' => $this->redirectUri(),
            'state' => $state,
            'code_challenge' => rtrim(strtr(base64_encode(hash('sha256', $codeVerifier, true)), '+/', '-_'), '='),
            'code_challenge_method' => 'S256',
        ];

        // GitHub App não usa escopos: as permissões são definidas no cadastro.
        if ($type === self::OAUTH_APP) {
            $query['scope'] = config('integrations.github.oauth_app.scopes');
        }

        return 'https://github.com/login/oauth/authorize?'.http_build_query($query);
    }

    /** @return array<string, mixed> atributos para IntegrationConnection */
    public function exchangeCode(string $type, string $code, string $codeVerifier): array
    {
        return $this->requestToken($type, [
            'code' => $code,
            'code_verifier' => $codeVerifier,
            'redirect_uri' => $this->redirectUri(),
        ]);
    }

    /** Token válido, renovando quando a aplicação usa tokens com expiração. */
    public function accessToken(IntegrationConnection $connection): string
    {
        if ($connection->needs_reauthorization) {
            throw new ReauthorizationRequiredException('A autorização do GitHub expirou ou foi revogada. Reconecte a conta.');
        }

        if (! $this->isExpiring($connection)) {
            return $connection->access_token;
        }

        // O refresh token é de uso único: duas renovações simultâneas o invalidariam.
        return Cache::lock('github:refresh:'.$connection->id, 30)->block(15, function () use ($connection): string {
            $connection->refresh();

            if (! $this->isExpiring($connection)) {
                return $connection->access_token;
            }

            if ($connection->refresh_token === null || $connection->refresh_expires_at?->isPast()) {
                $this->requireReauthorization($connection);
            }

            try {
                $tokens = $this->requestToken($connection->auth_type, [
                    'grant_type' => 'refresh_token',
                    'refresh_token' => $connection->refresh_token,
                ]);
            } catch (ReauthorizationRequiredException) {
                $this->requireReauthorization($connection);
            }

            $connection->update($tokens);

            return $connection->access_token;
        });
    }

    public function requireReauthorization(IntegrationConnection $connection): never
    {
        $connection->update(['needs_reauthorization' => true]);

        throw new ReauthorizationRequiredException('A autorização do GitHub expirou ou foi revogada. Reconecte a conta.');
    }

    /**
     * Revoga no GitHub. A autorização inteira só é removida quando nenhuma outra
     * conta do TI Vagas usa o mesmo usuário GitHub; senão, apenas este token.
     */
    public function revoke(IntegrationConnection $connection): void
    {
        $type = $connection->auth_type;
        $clientId = config("integrations.github.$type.client_id");
        $shared = IntegrationConnection::query()
            ->where('provider', 'github')
            ->where('auth_type', $type)
            ->where('external_user_id', $connection->external_user_id)
            ->whereKeyNot($connection->id)
            ->exists();

        // Token expirado devolve 404 mesmo com a autorização ainda válida: renova antes.
        if ($this->isExpiring($connection)) {
            try {
                $this->accessToken($connection);
            } catch (IntegrationException) {
                throw new IntegrationException('Não foi possível renovar o token para revogar o acesso.');
            }
        }

        try {
            $response = Http::withBasicAuth($clientId, config("integrations.github.$type.client_secret"))
                ->withHeaders(['Accept' => 'application/vnd.github+json', 'User-Agent' => 'TI-Vagas'])
                ->connectTimeout(5)->timeout(10)
                ->delete("https://api.github.com/applications/$clientId/".($shared ? 'token' : 'grant'), [
                    'access_token' => $connection->access_token,
                ]);
        } catch (ConnectionException) {
            throw new IntegrationException('Não foi possível falar com o GitHub para revogar o acesso.');
        }

        // 404/422: o token já não vale.
        if (! $response->successful() && ! in_array($response->status(), [404, 422], true)) {
            throw new IntegrationException('O GitHub não confirmou a revogação do acesso.');
        }
    }

    private function isExpiring(IntegrationConnection $connection): bool
    {
        return $connection->expires_at !== null && $connection->expires_at->lessThan(now()->addMinutes(5));
    }

    /**
     * @param  array<string, string>  $parameters
     * @return array<string, mixed>
     */
    private function requestToken(string $type, array $parameters): array
    {
        try {
            $response = Http::asForm()->acceptJson()->connectTimeout(5)->timeout(15)
                ->post('https://github.com/login/oauth/access_token', $parameters + [
                    'client_id' => config("integrations.github.$type.client_id"),
                    'client_secret' => config("integrations.github.$type.client_secret"),
                ]);
        } catch (ConnectionException) {
            throw new IntegrationException('Não foi possível conectar ao GitHub. Tente novamente.');
        }

        // Erros de OAuth chegam com HTTP 200 e um campo "error".
        $error = $response->json('error');
        $token = $response->json('access_token');

        if (in_array($error, ['bad_refresh_token', 'bad_verification_code'], true)) {
            throw new ReauthorizationRequiredException('O código ou token de autorização não é mais válido. Conecte novamente.');
        }

        if (! $response->successful() || $error !== null || ! is_string($token) || $token === '') {
            Log::warning('github.oauth.failed', ['status' => $response->status(), 'error' => $error, 'type' => $type]);

            throw new IntegrationException('O GitHub recusou a autorização. Tente conectar novamente.');
        }

        $seconds = fn (string $key) => is_numeric($response->json($key)) ? now()->addSeconds((int) $response->json($key)) : null;

        return [
            'access_token' => $token,
            'refresh_token' => $response->json('refresh_token'),
            'expires_at' => $seconds('expires_in'),
            'refresh_expires_at' => $seconds('refresh_token_expires_in'),
            'scopes' => $response->json('scope') ?: null,
            'needs_reauthorization' => false,
        ];
    }
}
