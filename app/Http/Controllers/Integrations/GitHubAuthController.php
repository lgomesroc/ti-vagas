<?php

namespace App\Http\Controllers\Integrations;

use App\Http\Controllers\Controller;
use App\Integrations\Exceptions\IntegrationException;
use App\Integrations\GitHub\GitHubClient;
use App\Integrations\GitHub\GitHubOAuth;
use App\Models\IntegrationConnection;
use App\Models\IntegrationLog;
use App\Services\Applications\CurrentWorkspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GitHubAuthController extends Controller
{
    private const SESSION_KEY = 'github_oauth';

    public function redirect(Request $request, GitHubOAuth $oauth, CurrentWorkspace $workspace): RedirectResponse
    {
        $data = $request->validate(['type' => ['required', Rule::in($oauth->enabledTypes())]]);

        $pending = [
            'state' => Str::random(40),
            'verifier' => Str::random(64),
            'type' => $data['type'],
            'workspace_id' => $workspace->getOrCreate()->id,
            'expires_at' => now()->addMinutes(10)->timestamp,
        ];
        $request->session()->put(self::SESSION_KEY, $pending);

        return redirect()->away($oauth->authorizationUrl($pending['type'], $pending['state'], $pending['verifier']));
    }

    public function callback(Request $request, GitHubOAuth $oauth, GitHubClient $client, CurrentWorkspace $workspace): RedirectResponse
    {
        // O state é de uso único: retirado da sessão antes de qualquer validação.
        $pending = $request->session()->pull(self::SESSION_KEY);
        $state = $request->query('state');
        $back = redirect()->route('integrations.index');

        if (! is_array($pending)
            || ! is_string($state)
            || ! hash_equals($pending['state'], $state)
            || $workspace->get() === null
            || $pending['workspace_id'] !== $workspace->get()->id
            || $pending['expires_at'] < now()->timestamp) {
            return $back->with('error', 'Não foi possível validar o retorno do GitHub. Inicie a conexão novamente.');
        }

        $code = $request->query('code');

        if ($request->query('error') !== null || ! is_string($code)) {
            return $back->with('error', 'A conexão com o GitHub foi cancelada.');
        }

        try {
            $tokens = $oauth->exchangeCode($pending['type'], $code, $pending['verifier']);

            // O usuário pode desmarcar escopos no GitHub.
            $granted = preg_split('/[\s,]+/', (string) $tokens['scopes'], -1, PREG_SPLIT_NO_EMPTY);

            if ($pending['type'] === GitHubOAuth::OAUTH_APP && ! in_array('project', $granted, true)) {
                return $back->with('error', 'A permissão de Projects não foi concedida. Conecte novamente e autorize o acesso.');
            }

            $probe = new IntegrationConnection($tokens + ['auth_type' => $pending['type'], 'external_user_id' => 'pending']);
            $viewer = $client->graphql($probe, 'query { viewer { id login } }')['viewer'];
        } catch (IntegrationException $exception) {
            return $back->with('error', $exception->getMessage());
        }

        $connection = $workspace->get()->integrationConnections()->firstOrNew([
            'provider' => 'github',
            'auth_type' => $pending['type'],
        ]);

        // Outra conta GitHub: os quadros da anterior não valem mais.
        if ($connection->exists && $connection->external_user_id !== $viewer['id']) {
            try {
                $oauth->revoke($connection);
            } catch (IntegrationException) {
                IntegrationLog::record($workspace->get()->id, 'github', 'revoke_previous', false, $connection->external_login);
            }

            $connection->boards()->delete();
        }

        $connection->fill($tokens + ['external_user_id' => $viewer['id'], 'external_login' => $viewer['login']])->save();
        IntegrationLog::record($workspace->get()->id, 'github', 'connected', true, $viewer['login']);

        return $back->with('status', "GitHub conectado como {$viewer['login']}.");
    }
}
