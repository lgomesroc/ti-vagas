<?php

namespace Tests\Feature;

use App\Models\IntegrationConnection;
use App\Models\Workspace;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\FakesGitHub;
use Tests\TestCase;

class GitHubOAuthTest extends TestCase
{
    use FakesGitHub, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpGitHub();
        $this->workspace = $this->newWorkspace();
        $this->useWorkspace($this->workspace);
    }

    /** @return array<string, string> parâmetros enviados ao GitHub */
    private function startConnection(string $type = 'oauth_app'): array
    {
        $location = $this->post(route('integrations.github.connect'), ['type' => $type])->assertRedirect()->headers->get('Location');
        $this->assertStringStartsWith('https://github.com/login/oauth/authorize?', $location);
        parse_str((string) parse_url($location, PHP_URL_QUERY), $query);

        return $query;
    }

    public function test_a_first_visit_without_a_cookie_gets_an_anonymous_workspace_when_connecting(): void
    {
        $this->unencryptedCookies = [];
        $response = $this->post(route('integrations.github.connect'), ['type' => 'oauth_app'])->assertRedirect();

        $cookie = collect($response->headers->getCookies())->first(fn ($c) => $c->getName() === Workspace::COOKIE);
        $this->assertNotNull($cookie);
        $this->assertTrue($cookie->isHttpOnly());
        $this->assertDatabaseHas('workspaces', ['token_hash' => hash('sha256', $cookie->getValue())]);
        $this->assertDatabaseMissing('workspaces', ['token_hash' => $cookie->getValue()]);
    }

    public function test_authorization_request_uses_state_pkce_and_minimal_scopes(): void
    {
        $query = $this->startConnection();

        $this->assertSame('oauth-id', $query['client_id']);
        $this->assertSame('project read:org', $query['scope']);
        $this->assertSame('S256', $query['code_challenge_method']);
        $this->assertSame(40, strlen($query['state']));
        $this->assertStringNotContainsString('repo', $query['scope']);
    }

    public function test_github_app_sends_no_scope(): void
    {
        $this->assertArrayNotHasKey('scope', $this->startConnection('github_app'));
    }

    public function test_successful_callback_stores_encrypted_token(): void
    {
        $query = $this->startConnection();

        $this->get(route('integrations.github.callback', ['code' => 'abc', 'state' => $query['state']]))
            ->assertRedirect(route('integrations.index'))->assertSessionHas('status');

        $connection = IntegrationConnection::sole();
        $this->assertSame('maria', $connection->external_login);
        $this->assertSame('gho_secret', $connection->access_token);
        $this->assertStringNotContainsString('gho_secret', DB::table('integration_connections')->value('access_token'));
        $this->assertArrayNotHasKey('access_token', $connection->toArray());

        Http::assertSent(fn (Request $request) => str_contains($request->url(), 'access_token')
            && $request['client_secret'] === 'oauth-secret'
            && rtrim(strtr(base64_encode(hash('sha256', $request['code_verifier'], true)), '+/', '-_'), '=') === $query['code_challenge']);
    }

    public function test_invalid_state_is_rejected_without_exchanging_the_code(): void
    {
        $this->startConnection();

        $this->get(route('integrations.github.callback', ['code' => 'abc', 'state' => 'forjado']))->assertSessionHas('error');

        $this->assertDatabaseCount('integration_connections', 0);
        Http::assertNothingSent();
    }

    public function test_state_cannot_be_reused_or_used_by_another_browser(): void
    {
        $query = $this->startConnection();
        $this->useWorkspace($this->newWorkspace());
        $this->get(route('integrations.github.callback', ['code' => 'abc', 'state' => $query['state']]))->assertSessionHas('error');

        $this->useWorkspace($this->workspace);
        $this->get(route('integrations.github.callback', ['code' => 'abc', 'state' => $query['state']]))->assertSessionHas('error');
        $this->assertDatabaseCount('integration_connections', 0);
    }

    public function test_expired_state_is_rejected(): void
    {
        $query = $this->startConnection();
        $this->travel(11)->minutes();

        $this->get(route('integrations.github.callback', ['code' => 'abc', 'state' => $query['state']]))->assertSessionHas('error');
        $this->assertDatabaseCount('integration_connections', 0);
    }

    public function test_user_denial_and_rejected_code_are_handled(): void
    {
        $query = $this->startConnection();
        $this->get(route('integrations.github.callback', ['error' => 'access_denied', 'state' => $query['state']]))->assertSessionHas('error');

        $this->overrides['token'] = Http::response(['error' => 'bad_verification_code']);
        $query = $this->startConnection();
        $this->get(route('integrations.github.callback', ['code' => 'x', 'state' => $query['state']]))->assertSessionHas('error');
        $this->assertDatabaseCount('integration_connections', 0);
    }

    public function test_missing_project_scope_is_reported(): void
    {
        $this->overrides['token'] = Http::response(['access_token' => 'gho_x', 'scope' => 'read:org']);
        $query = $this->startConnection();

        $this->get(route('integrations.github.callback', ['code' => 'abc', 'state' => $query['state']]))->assertSessionHas('error');
        $this->assertDatabaseCount('integration_connections', 0);
    }

    public function test_invalid_token_requires_reauthorization(): void
    {
        $connection = $this->connectGitHub($this->workspace);
        $this->overrides['viewerProjects'] = Http::response(['message' => 'Bad credentials'], 401);

        $this->get(route('integrations.remote-boards', $connection))
            ->assertRedirect(route('integrations.index'))->assertSessionHas('error');

        $this->assertTrue($connection->refresh()->needs_reauthorization);
        $this->get(route('integrations.index'))->assertSee('Conecte novamente');
    }

    public function test_expiring_token_is_refreshed_and_rotated(): void
    {
        $connection = $this->connectGitHub($this->workspace, [
            'auth_type' => 'github_app', 'refresh_token' => 'ghr_old',
            'expires_at' => now()->subMinute(), 'refresh_expires_at' => now()->addMonth(),
        ]);
        $this->overrides['token'] = Http::response(['access_token' => 'ghu_new', 'refresh_token' => 'ghr_new', 'expires_in' => 28800, 'refresh_token_expires_in' => 15897600]);

        $this->get(route('integrations.remote-boards', $connection))->assertOk();

        $connection->refresh();
        $this->assertSame('ghu_new', $connection->access_token);
        $this->assertSame('ghr_new', $connection->refresh_token);
        Http::assertSent(fn (Request $request) => ($request['grant_type'] ?? null) === 'refresh_token' && $request['refresh_token'] === 'ghr_old');
    }

    public function test_rejected_refresh_token_requires_reauthorization(): void
    {
        $connection = $this->connectGitHub($this->workspace, ['auth_type' => 'github_app', 'refresh_token' => 'ghr_old', 'expires_at' => now()->subMinute()]);
        $this->overrides['token'] = Http::response(['error' => 'bad_refresh_token']);

        $this->get(route('integrations.remote-boards', $connection))->assertSessionHas('error');
        $this->assertTrue($connection->refresh()->needs_reauthorization);
    }

    public function test_disconnect_revokes_and_deletes_tokens(): void
    {
        $connection = $this->connectGitHub($this->workspace);
        $this->board($connection);

        $this->delete(route('integrations.disconnect', $connection))->assertSessionHas('status');

        $this->assertDatabaseCount('integration_connections', 0);
        $this->assertDatabaseCount('integration_boards', 0);
        Http::assertSent(fn (Request $request) => $request->method() === 'DELETE' && str_ends_with($request->url(), '/applications/oauth-id/grant'));
    }

    public function test_disconnect_keeps_the_grant_used_by_another_account_and_survives_failures(): void
    {
        $connection = $this->connectGitHub($this->workspace);
        $this->connectGitHub($this->newWorkspace());
        $this->overrides['revoke'] = Http::response([], 500);

        $this->delete(route('integrations.disconnect', $connection))->assertSessionHas('error');

        $this->assertDatabaseCount('integration_connections', 1);
        Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '/applications/oauth-id/token'));
    }

    public function test_disconnect_refreshes_an_expired_token_before_revoking(): void
    {
        $connection = $this->connectGitHub($this->workspace, ['auth_type' => 'github_app', 'refresh_token' => 'ghr_old', 'expires_at' => now()->subHour()]);
        $this->overrides['token'] = Http::response(['access_token' => 'ghu_new', 'refresh_token' => 'ghr_new', 'expires_in' => 28800]);

        $this->delete(route('integrations.disconnect', $connection))->assertSessionHas('status');

        Http::assertSent(fn (Request $request) => $request->method() === 'DELETE' && $request['access_token'] === 'ghu_new');
    }

    public function test_disconnect_does_not_claim_revocation_when_it_cannot_refresh(): void
    {
        $connection = $this->connectGitHub($this->workspace, ['auth_type' => 'github_app', 'refresh_token' => 'ghr_old', 'expires_at' => now()->subHour()]);
        $this->overrides['token'] = Http::response(['error' => 'bad_refresh_token']);

        $this->delete(route('integrations.disconnect', $connection))->assertSessionHas('error');
        $this->assertDatabaseCount('integration_connections', 0);
    }

    public function test_one_browser_cannot_use_or_remove_another_browsers_connection(): void
    {
        $other = $this->connectGitHub($this->newWorkspace());

        $this->delete(route('integrations.disconnect', $other))->assertNotFound();
        $this->get(route('integrations.remote-boards', $other))->assertNotFound();
        $this->get(route('integrations.boards.show', $this->board($other)))->assertNotFound();
        $this->assertDatabaseCount('integration_connections', 1);
    }
}
