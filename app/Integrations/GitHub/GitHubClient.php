<?php

namespace App\Integrations\GitHub;

use App\Integrations\Exceptions\IntegrationException;
use App\Integrations\Exceptions\PermissionDeniedException;
use App\Integrations\Exceptions\RateLimitException;
use App\Integrations\Exceptions\ResourceNotFoundException;
use App\Models\IntegrationConnection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Sleep;

class GitHubClient
{
    private const GRAPHQL = 'https://api.github.com/graphql';

    private const REST = 'https://api.github.com';

    private bool $hasMutated = false;

    public function __construct(private readonly GitHubOAuth $oauth) {}

    /**
     * Sem repetição automática: repetir uma mutation que falhou de forma ambígua
     * poderia criar o mesmo item duas vezes.
     *
     * @param  array<string, mixed>  $variables
     * @return array<string, mixed>
     */
    public function graphql(IntegrationConnection $connection, string $query, array $variables = []): array
    {
        if (str_starts_with(ltrim($query), 'mutation')) {
            $delay = (int) config('integrations.github.mutation_delay_ms');

            if ($this->hasMutated && $delay > 0) {
                Sleep::for($delay)->milliseconds();
            }

            $this->hasMutated = true;
        }

        $response = $this->send($connection, fn (PendingRequest $request): Response => $request->post(self::GRAPHQL, [
            'query' => $query,
            'variables' => (object) $variables,
        ]));

        $errors = $response->json('errors');

        if (is_array($errors) && $errors !== []) {
            $this->throwForGraphQlErrors($connection, $response, $errors);
        }

        $data = $response->json('data');

        if (! is_array($data)) {
            throw new IntegrationException('O GitHub devolveu uma resposta inesperada.');
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    public function rest(IntegrationConnection $connection, string $path, array $query = []): array
    {
        return (array) $this->send($connection, fn (PendingRequest $request): Response => $request->get(self::REST.$path, $query))->json();
    }

    /** @param callable(PendingRequest): Response $call */
    private function send(IntegrationConnection $connection, callable $call): Response
    {
        $this->assertNotCoolingDown($connection);

        $request = Http::withToken($this->oauth->accessToken($connection))
            ->withHeaders(['Accept' => 'application/vnd.github+json', 'User-Agent' => 'TI-Vagas'])
            ->connectTimeout(5)->timeout(15);

        try {
            $response = $call($request);
        } catch (ConnectionException) {
            throw new IntegrationException('O GitHub não respondeu a tempo. Tente sincronizar novamente.');
        }

        if ($response->status() === 401) {
            $this->oauth->requireReauthorization($connection);
        }

        $message = (string) $response->json('message');

        if ($response->status() === 429 || ($response->status() === 403 && $this->looksRateLimited($response, $message))) {
            $this->rateLimited($connection, $response);
        }

        if ($response->status() === 403) {
            throw new PermissionDeniedException('O GitHub negou o acesso. Verifique as permissões da aplicação e a aprovação na organização.');
        }

        if ($response->status() === 404) {
            throw new ResourceNotFoundException('Recurso não encontrado no GitHub.');
        }

        if (! $response->successful()) {
            Log::warning('github.api.failed', ['status' => $response->status()]);

            throw new IntegrationException('O GitHub está indisponível no momento. Tente novamente.');
        }

        return $response;
    }

    /** @param list<array<string, mixed>> $errors */
    private function throwForGraphQlErrors(IntegrationConnection $connection, Response $response, array $errors): never
    {
        $types = array_column($errors, 'type');
        $messages = implode(' | ', array_column($errors, 'message'));

        if (in_array('RATE_LIMITED', $types, true) || in_array('RATE_LIMIT', $types, true) || $this->looksRateLimited($response, $messages)) {
            $this->rateLimited($connection, $response);
        }

        if (in_array('INSUFFICIENT_SCOPES', $types, true)
            || in_array('FORBIDDEN', $types, true)
            || str_contains($messages, 'Resource not accessible')) {
            throw new PermissionDeniedException('Permissões insuficientes no GitHub. Reconecte a conta ou peça a aprovação da aplicação à organização.');
        }

        if (in_array('NOT_FOUND', $types, true)) {
            throw new ResourceNotFoundException('O projeto ou item não existe mais no GitHub, ou você perdeu o acesso a ele.');
        }

        Log::warning('github.graphql.failed', ['types' => $types, 'message' => mb_substr($messages, 0, 300)]);

        throw new IntegrationException('O GitHub não conseguiu concluir a operação.');
    }

    private function looksRateLimited(Response $response, string $message): bool
    {
        return $response->header('Retry-After') !== ''
            || $response->header('X-RateLimit-Remaining') === '0'
            || stripos($message, 'rate limit') !== false;
    }

    private function rateLimited(IntegrationConnection $connection, Response $response): never
    {
        $seconds = 60;

        if (is_numeric($response->header('Retry-After'))) {
            $seconds = (int) $response->header('Retry-After');
        } elseif ($response->header('X-RateLimit-Remaining') === '0' && is_numeric($response->header('X-RateLimit-Reset'))) {
            $seconds = (int) $response->header('X-RateLimit-Reset') - now()->timestamp;
        }

        $seconds = min(3600, max(1, $seconds));
        Cache::put($this->cooldownKey($connection), now()->timestamp + $seconds, $seconds);

        throw new RateLimitException($seconds);
    }

    /** Insistir durante o limite pode bloquear a aplicação inteira. */
    private function assertNotCoolingDown(IntegrationConnection $connection): void
    {
        $remaining = (int) Cache::get($this->cooldownKey($connection), 0) - now()->timestamp;

        if ($remaining > 0) {
            throw new RateLimitException($remaining);
        }
    }

    private function cooldownKey(IntegrationConnection $connection): string
    {
        return "github:cooldown:{$connection->auth_type}:{$connection->external_user_id}";
    }
}
