<?php

namespace App\Integrations\GitHub;

use App\Enums\ApplicationStatus;
use App\Integrations\Contracts\TaskBoardProvider;
use App\Integrations\Data\ApplicationCard;
use App\Integrations\Data\RemoteBoard;
use App\Integrations\Data\RemoteItem;
use App\Integrations\Data\RemoteOwner;
use App\Integrations\Data\RemoteStatusField;
use App\Integrations\Exceptions\IntegrationException;
use App\Integrations\Exceptions\PermissionDeniedException;
use App\Integrations\Exceptions\ResourceNotFoundException;
use App\Models\IntegrationConnection;

/** GitHub Projects v2 (GraphQL). Projects clássicos não são usados. */
class GitHubProjectsProvider implements TaskBoardProvider
{
    private const MAX_PAGES = 20;

    private const PROJECT = 'id title url closed public viewerCanUpdate owner { ... on User { login } ... on Organization { login } }';

    private const SELECT_FIELD = 'id name options { id name }';

    public function __construct(
        private readonly GitHubClient $client,
        private readonly GitHubOAuth $oauth,
    ) {}

    public function label(): string
    {
        return 'GitHub Projects';
    }

    public function listBoards(IntegrationConnection $connection): array
    {
        $boards = [];
        $owners = [];
        $warnings = [];

        if ($connection->auth_type === GitHubOAuth::OAUTH_APP) {
            $viewer = $this->client->graphql($connection, 'query { viewer { id login } }')['viewer'];
            $owners[] = new RemoteOwner($viewer['id'], $viewer['login'], false);

            $this->paginate(
                $connection,
                'query($after: String) { viewer { projectsV2(first: 50, after: $after) { pageInfo { hasNextPage endCursor } nodes { '.self::PROJECT.' } } } }',
                [],
                'viewer.projectsV2',
                function (array $node) use (&$boards): void {
                    $this->collect($boards, $node);
                },
            );

            $logins = [];

            try {
                $this->paginate(
                    $connection,
                    'query($after: String) { viewer { organizations(first: 50, after: $after) { pageInfo { hasNextPage endCursor } nodes { login } } } }',
                    [],
                    'viewer.organizations',
                    function (array $node) use (&$logins): void {
                        $logins[] = $node['login'];
                    },
                );
            } catch (PermissionDeniedException) {
                $warnings[] = 'Não foi possível listar suas organizações. Reconecte e autorize o acesso de leitura a organizações.';
            }
        } else {
            $logins = $this->installedOrganizations($connection);
            $warnings[] = 'A conexão por GitHub App mostra apenas projetos de organizações onde a aplicação está instalada. Para projetos pessoais, conecte pela opção de conta pessoal.';
        }

        foreach ($logins as $login) {
            try {
                $owner = null;
                $this->paginate(
                    $connection,
                    'query($login: String!, $after: String) { organization(login: $login) { id login viewerCanCreateProjects projectsV2(first: 50, after: $after) { pageInfo { hasNextPage endCursor } nodes { '.self::PROJECT.' } } } }',
                    ['login' => $login],
                    'organization.projectsV2',
                    function (array $node) use (&$boards): void {
                        $this->collect($boards, $node);
                    },
                    function (array $data) use (&$owner): void {
                        $organization = $data['organization'];
                        $owner = $organization['viewerCanCreateProjects']
                            ? new RemoteOwner($organization['id'], $organization['login'], true)
                            : null;
                    },
                );

                if ($owner !== null) {
                    $owners[] = $owner;
                }
            } catch (PermissionDeniedException|ResourceNotFoundException) {
                // Uma organização que exige aprovação não esconde as demais.
                $warnings[] = "Sem acesso aos projetos de {$login}. Um administrador da organização pode precisar aprovar o TI Vagas.";
            }
        }

        return ['boards' => $boards, 'owners' => $owners, 'warnings' => $warnings];
    }

    public function board(IntegrationConnection $connection, string $boardId): RemoteBoard
    {
        $node = $this->client->graphql(
            $connection,
            'query($id: ID!) { node(id: $id) { ... on ProjectV2 { '.self::PROJECT.' } } }',
            ['id' => $boardId],
        )['node'] ?? null;

        if (empty($node['id'])) {
            throw new ResourceNotFoundException('Projeto não encontrado no GitHub.');
        }

        return $this->toBoard($node);
    }

    public function statusField(IntegrationConnection $connection, string $boardId): ?RemoteStatusField
    {
        $data = $this->client->graphql(
            $connection,
            'query($id: ID!) { node(id: $id) { ... on ProjectV2 { fields(first: 100) { nodes { ... on ProjectV2SingleSelectField { '.self::SELECT_FIELD.' } } } } } }',
            ['id' => $boardId],
        );

        foreach ($data['node']['fields']['nodes'] ?? [] as $field) {
            if (isset($field['options']) && mb_strtolower($field['name']) === 'status') {
                return $this->toStatusField($field);
            }
        }

        return null;
    }

    public function createBoard(IntegrationConnection $connection, string $ownerId, string $title): RemoteBoard
    {
        $data = $this->client->graphql(
            $connection,
            'mutation($input: CreateProjectV2Input!) { createProjectV2(input: $input) { projectV2 { '.self::PROJECT.' } } }',
            ['input' => ['ownerId' => $ownerId, 'title' => $title]],
        );

        return $this->toBoard($data['createProjectV2']['projectV2']);
    }

    /**
     * Substitui as opções do Status. Chamado somente para o projeto que o TI Vagas
     * acabou de criar (vazio), nunca para um projeto existente.
     */
    public function configureNewBoard(IntegrationConnection $connection, string $boardId): ?RemoteStatusField
    {
        $colors = ['GRAY', 'BLUE', 'PURPLE', 'YELLOW', 'GREEN', 'RED'];
        $options = [];

        foreach (ApplicationStatus::cases() as $index => $status) {
            $options[] = ['name' => $status->label(), 'color' => $colors[$index], 'description' => ''];
        }

        $current = $this->statusField($connection, $boardId);

        if ($current === null) {
            $data = $this->client->graphql(
                $connection,
                'mutation($input: CreateProjectV2FieldInput!) { createProjectV2Field(input: $input) { projectV2Field { ... on ProjectV2SingleSelectField { '.self::SELECT_FIELD.' } } } }',
                ['input' => ['projectId' => $boardId, 'dataType' => 'SINGLE_SELECT', 'name' => 'Status', 'singleSelectOptions' => $options]],
            );

            return $this->toStatusField($data['createProjectV2Field']['projectV2Field']);
        }

        $data = $this->client->graphql(
            $connection,
            'mutation($input: UpdateProjectV2FieldInput!) { updateProjectV2Field(input: $input) { projectV2Field { ... on ProjectV2SingleSelectField { '.self::SELECT_FIELD.' } } } }',
            ['input' => ['fieldId' => $current->id, 'singleSelectOptions' => $options]],
        );

        return $this->toStatusField($data['updateProjectV2Field']['projectV2Field']);
    }

    public function createItem(IntegrationConnection $connection, string $boardId, ApplicationCard $card): RemoteItem
    {
        $data = $this->client->graphql(
            $connection,
            'mutation($input: AddProjectV2DraftIssueInput!) { addProjectV2DraftIssue(input: $input) { projectItem { id content { ... on DraftIssue { id } } } } }',
            ['input' => ['projectId' => $boardId, 'title' => $card->title, 'body' => $card->body]],
        );

        $item = $data['addProjectV2DraftIssue']['projectItem'] ?? null;

        if (empty($item['id'])) {
            throw new IntegrationException('O GitHub não confirmou a criação do item.');
        }

        return new RemoteItem($item['id'], $item['content']['id'] ?? null);
    }

    public function updateItem(IntegrationConnection $connection, string $boardId, RemoteItem $item, ApplicationCard $card): void
    {
        if ($item->contentId === null) {
            return;
        }

        $this->client->graphql(
            $connection,
            'mutation($input: UpdateProjectV2DraftIssueInput!) { updateProjectV2DraftIssue(input: $input) { draftIssue { id } } }',
            ['input' => ['draftIssueId' => $item->contentId, 'title' => $card->title, 'body' => $card->body]],
        );
    }

    public function updateStatus(IntegrationConnection $connection, string $boardId, string $itemId, string $fieldId, string $optionId): void
    {
        $this->client->graphql(
            $connection,
            'mutation($input: UpdateProjectV2ItemFieldValueInput!) { updateProjectV2ItemFieldValue(input: $input) { projectV2Item { id } } }',
            ['input' => [
                'projectId' => $boardId,
                'itemId' => $itemId,
                'fieldId' => $fieldId,
                'value' => ['singleSelectOptionId' => $optionId],
            ]],
        );
    }

    public function findItem(IntegrationConnection $connection, string $boardId, string $referenceUrl): ?RemoteItem
    {
        foreach ($this->listItems($connection, $boardId) as $item) {
            if (str_contains($item['body'], $referenceUrl)) {
                return new RemoteItem($item['id'], $item['content_id']);
            }
        }

        return null;
    }

    public function item(IntegrationConnection $connection, string $itemId): ?RemoteItem
    {
        try {
            $node = $this->client->graphql(
                $connection,
                'query($itemId: ID!) { node(id: $itemId) { ... on ProjectV2Item { id content { ... on DraftIssue { id } } } } }',
                ['itemId' => $itemId],
            )['node'] ?? null;
        } catch (ResourceNotFoundException) {
            return null;
        }

        return empty($node['id']) ? null : new RemoteItem($node['id'], $node['content']['id'] ?? null);
    }

    public function listItems(IntegrationConnection $connection, string $boardId): array
    {
        $items = [];
        $complete = $this->paginate(
            $connection,
            'query($id: ID!, $after: String) { node(id: $id) { ... on ProjectV2 { items(first: 100, after: $after) { pageInfo { hasNextPage endCursor } nodes { id '
                .'content { __typename ... on DraftIssue { id title body } ... on Issue { title body } ... on PullRequest { title body } } '
                .'fieldValueByName(name: "Status") { ... on ProjectV2ItemFieldSingleSelectValue { name } } } } } } }',
            ['id' => $boardId],
            'node.items',
            function (array $node) use (&$items): void {
                $items[] = [
                    'id' => $node['id'],
                    // Somente rascunhos têm o id consultado: só o texto deles é editável aqui.
                    'content_id' => $node['content']['id'] ?? null,
                    'type' => $node['content']['__typename'] ?? 'Redacted',
                    'title' => $node['content']['title'] ?? '(sem acesso)',
                    'body' => $node['content']['body'] ?? '',
                    'status' => $node['fieldValueByName']['name'] ?? null,
                ];
            },
        );

        // Sem ler o quadro inteiro não dá para afirmar que um item não existe.
        if (! $complete) {
            throw new IntegrationException('O projeto tem itens demais para ser conferido por completo.');
        }

        return $items;
    }

    public function revoke(IntegrationConnection $connection): void
    {
        $this->oauth->revoke($connection);
    }

    /** @return list<string> */
    private function installedOrganizations(IntegrationConnection $connection): array
    {
        $logins = [];

        for ($page = 1; $page <= self::MAX_PAGES; $page++) {
            $installations = $this->client->rest($connection, '/user/installations', ['per_page' => 100, 'page' => $page])['installations'] ?? [];

            foreach ($installations as $installation) {
                if (($installation['account']['type'] ?? null) === 'Organization') {
                    $logins[] = $installation['account']['login'];
                }
            }

            if (count($installations) < 100) {
                break;
            }
        }

        return $logins;
    }

    /**
     * Percorre uma conexão GraphQL paginada. Devolve false se atingiu o limite de páginas.
     *
     * @param  array<string, mixed>  $variables
     */
    private function paginate(IntegrationConnection $connection, string $query, array $variables, string $path, callable $onNode, ?callable $onPage = null): bool
    {
        $after = null;

        for ($page = 0; $page < self::MAX_PAGES; $page++) {
            $data = $this->client->graphql($connection, $query, $variables + ['after' => $after]);
            $result = data_get($data, $path);

            if (! is_array($result)) {
                throw new ResourceNotFoundException('Recurso não encontrado no GitHub.');
            }

            if ($onPage !== null) {
                $onPage($data);
            }

            foreach (array_filter($result['nodes'] ?? []) as $node) {
                $onNode($node);
            }

            if (! ($result['pageInfo']['hasNextPage'] ?? false)) {
                return true;
            }

            $after = $result['pageInfo']['endCursor'];
        }

        return false;
    }

    /**
     * @param  list<RemoteBoard>  $boards
     * @param  array<string, mixed>  $node
     */
    private function collect(array &$boards, array $node): void
    {
        if (! ($node['closed'] ?? false)) {
            $boards[] = $this->toBoard($node);
        }
    }

    /** @param array<string, mixed> $node */
    private function toBoard(array $node): RemoteBoard
    {
        return new RemoteBoard(
            id: $node['id'],
            title: $node['title'],
            url: $node['url'],
            ownerLogin: $node['owner']['login'] ?? '',
            isPublic: (bool) ($node['public'] ?? false),
            canUpdate: (bool) ($node['viewerCanUpdate'] ?? false),
        );
    }

    /** @param array<string, mixed> $field */
    private function toStatusField(array $field): RemoteStatusField
    {
        return new RemoteStatusField($field['id'], array_column($field['options'], 'name', 'id'));
    }
}
