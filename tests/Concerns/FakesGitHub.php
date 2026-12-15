<?php

namespace Tests\Concerns;

use App\Http\Middleware\EnsureWelcomeAccepted;
use App\Models\IntegrationBoard;
use App\Models\IntegrationConnection;
use App\Models\JobApplication;
use App\Models\Workspace;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

/** GitHub falso: nenhuma requisição sai da máquina. */
trait FakesGitHub
{
    protected Workspace $workspace;

    /** Navegador anônimo: um espaço novo, identificado pelo cookie. */
    protected function newWorkspace(): Workspace
    {
        return Workspace::start();
    }

    protected function useWorkspace(Workspace $workspace): static
    {
        return $this->withUnencryptedCookie(Workspace::COOKIE, $workspace->plainToken);
    }

    /** @var list<array{operation: string, variables: array, query: string}> */
    protected array $graphql = [];

    /** @var array<string, mixed> respostas que substituem o padrão, por operação */
    protected array $overrides = [];

    protected function setUpGitHub(): void
    {
        config([
            'app.url' => 'https://tivagas.test',
            'integrations.github.mutation_delay_ms' => 0,
            'integrations.github.oauth_app.client_id' => 'oauth-id',
            'integrations.github.oauth_app.client_secret' => 'oauth-secret',
            'integrations.github.github_app.client_id' => 'app-id',
            'integrations.github.github_app.client_secret' => 'app-secret',
        ]);
        $this->withSession([EnsureWelcomeAccepted::TERMS_SESSION_KEY => EnsureWelcomeAccepted::TERMS_VERSION]);

        Http::preventStrayRequests();
        Http::fake(function (Request $request) {
            $url = $request->url();

            if (str_ends_with($url, '/graphql')) {
                return $this->answerGraphql($request);
            }

            if (str_contains($url, '/login/oauth/access_token')) {
                return $this->overrides['token'] ?? Http::response(['access_token' => 'gho_secret', 'scope' => 'project,read:org', 'token_type' => 'bearer']);
            }

            if (str_contains($url, '/applications/')) {
                return $this->overrides['revoke'] ?? Http::response('', 204);
            }

            if (str_contains($url, '/user/installations')) {
                return Http::response(['installations' => [
                    ['account' => ['login' => 'acme', 'type' => 'Organization']],
                    ['account' => ['login' => 'maria', 'type' => 'User']],
                ]]);
            }

            return Http::response([], 404);
        });
    }

    private function answerGraphql(Request $request)
    {
        $query = $request['query'];
        $variables = (array) $request['variables'];
        $operation = match (true) {
            str_contains($query, 'createProjectV2Field') => 'createField',
            str_contains($query, 'updateProjectV2Field') => 'updateField',
            str_contains($query, 'createProjectV2') => 'createProject',
            str_contains($query, 'addProjectV2DraftIssue') => 'createDraft',
            str_contains($query, 'updateProjectV2DraftIssue') => 'updateDraft',
            str_contains($query, 'updateProjectV2ItemFieldValue') => 'updateStatus',
            str_contains($query, 'viewer { projectsV2') => 'viewerProjects',
            str_contains($query, 'viewer { organizations') => 'organizations',
            str_contains($query, 'organization(login') => 'organizationProjects',
            str_contains($query, 'fields(first') => 'fields',
            str_contains($query, 'items(first') => 'items',
            str_contains($query, 'ProjectV2Item {') => 'item',
            str_contains($query, 'node(id') => 'project',
            default => 'viewer',
        };
        $this->graphql[] = compact('operation', 'variables', 'query');

        if (isset($this->overrides[$operation])) {
            $override = $this->overrides[$operation];

            return is_callable($override) ? $override($variables) : $override;
        }

        return Http::response(['data' => match ($operation) {
            'viewer' => ['viewer' => ['id' => 'U_1', 'login' => 'maria']],
            'viewerProjects' => ['viewer' => ['projectsV2' => $this->page([$this->project('PVT_1', 'Pessoal', 'maria')])]],
            'organizations' => ['viewer' => ['organizations' => $this->page([['login' => 'acme']])]],
            'organizationProjects' => ['organization' => ['id' => 'O_1', 'login' => 'acme', 'viewerCanCreateProjects' => true, 'projectsV2' => $this->page([$this->project('PVT_2', 'Da Acme', 'acme')])]],
            'project' => ['node' => $this->project($variables['id'], 'Pessoal', 'maria')],
            'fields' => ['node' => ['fields' => ['nodes' => [[], $this->statusField()]]]],
            'items' => ['node' => ['items' => $this->page([])]],
            'item' => ['node' => ['id' => $variables['itemId'], 'content' => ['id' => 'DI_1']]],
            'createProject' => ['createProjectV2' => ['projectV2' => $this->project('PVT_new', $variables['input']['title'], 'maria')]],
            'updateField' => ['updateProjectV2Field' => ['projectV2Field' => ['id' => 'F_status', 'name' => 'Status', 'options' => collect($variables['input']['singleSelectOptions'])->map(fn (array $option, int $index) => ['id' => "new_$index", 'name' => $option['name']])->all()]]],
            'createDraft' => ['addProjectV2DraftIssue' => ['projectItem' => ['id' => 'PVTI_1', 'content' => ['id' => 'DI_1']]]],
            'updateDraft' => ['updateProjectV2DraftIssue' => ['draftIssue' => ['id' => 'DI_1']]],
            'updateStatus' => ['updateProjectV2ItemFieldValue' => ['projectV2Item' => ['id' => 'PVTI_1']]],
        }]);
    }

    protected function page(array $nodes): array
    {
        return ['pageInfo' => ['hasNextPage' => false, 'endCursor' => null], 'nodes' => $nodes];
    }

    protected function project(string $id, string $title, string $owner, bool $public = false, bool $canUpdate = true): array
    {
        return ['id' => $id, 'title' => $title, 'url' => "https://github.com/users/$owner/projects/1", 'closed' => false, 'public' => $public, 'viewerCanUpdate' => $canUpdate, 'owner' => ['login' => $owner]];
    }

    protected function statusField(): array
    {
        return ['id' => 'F_status', 'name' => 'Status', 'options' => [
            ['id' => 'o_todo', 'name' => 'Todo'], ['id' => 'o_doing', 'name' => 'In Progress'],
            ['id' => 'o_interview', 'name' => 'Entrevista'], ['id' => 'o_done', 'name' => 'Done'],
        ]];
    }

    protected function graphqlError(string $type, string $message = 'erro')
    {
        return Http::response(['data' => null, 'errors' => [['type' => $type, 'message' => $message]]]);
    }

    /** @return list<array> */
    protected function operations(string $operation): array
    {
        return array_values(array_filter($this->graphql, fn (array $call) => $call['operation'] === $operation));
    }

    protected function connectGitHub(Workspace $workspace, array $attributes = []): IntegrationConnection
    {
        return $workspace->integrationConnections()->create($attributes + [
            'provider' => 'github', 'auth_type' => 'oauth_app', 'external_user_id' => 'U_1',
            'external_login' => 'maria', 'access_token' => 'gho_secret',
        ]);
    }

    protected function board(IntegrationConnection $connection, array $attributes = []): IntegrationBoard
    {
        return $connection->boards()->create($attributes + [
            'external_id' => 'PVT_1', 'title' => 'Pessoal', 'url' => 'https://github.com/users/maria/projects/1', 'owner_login' => 'maria',
            'status_field_id' => 'F_status',
            'status_options' => ['o_todo' => 'Todo', 'o_interview' => 'Entrevista'],
            'status_map' => ['saved' => 'o_todo', 'interview' => 'o_interview'],
        ]);
    }

    protected function application(Workspace $workspace, array $attributes = []): JobApplication
    {
        return $workspace->jobApplications()->create($attributes + ['company' => 'Acme', 'title' => 'Dev Júnior', 'job_url' => 'https://acme.example/vaga/1', 'source' => 'gupy']);
    }
}
