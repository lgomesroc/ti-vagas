<?php

namespace Tests\Feature;

use App\Models\IntegrationBoard;
use App\Models\IntegrationItem;
use App\Models\JobApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\FakesGitHub;
use Tests\TestCase;

class GitHubProjectsTest extends TestCase
{
    use FakesGitHub, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpGitHub();
        $this->workspace = $this->newWorkspace();
        $this->useWorkspace($this->workspace);
    }

    public function test_lists_personal_and_organization_projects(): void
    {
        $this->get(route('integrations.remote-boards', $this->connectGitHub($this->workspace)))
            ->assertOk()->assertSee('Pessoal')->assertSee('Da Acme');

        $this->assertSame(['login' => 'acme', 'after' => null], $this->operations('organizationProjects')[0]['variables']);
    }

    public function test_project_pagination_is_followed(): void
    {
        $this->overrides['viewerProjects'] = fn (array $variables) => Http::response(['data' => ['viewer' => ['projectsV2' => [
            'pageInfo' => ['hasNextPage' => $variables['after'] === null, 'endCursor' => 'c1'],
            'nodes' => [$this->project('PVT_'.($variables['after'] ?? 'a'), $variables['after'] ? 'Segunda página' : 'Primeira página', 'maria')],
        ]]]]);

        $this->get(route('integrations.remote-boards', $this->connectGitHub($this->workspace)))
            ->assertSee('Primeira página')->assertSee('Segunda página');
    }

    public function test_organization_without_approval_does_not_hide_the_others(): void
    {
        $this->overrides['organizationProjects'] = $this->graphqlError('FORBIDDEN');

        $this->get(route('integrations.remote-boards', $this->connectGitHub($this->workspace)))
            ->assertOk()->assertSee('Pessoal')->assertSee('Sem acesso aos projetos de acme');
    }

    public function test_github_app_lists_only_organizations_where_installed(): void
    {
        $this->get(route('integrations.remote-boards', $this->connectGitHub($this->workspace, ['auth_type' => 'github_app'])))
            ->assertOk()->assertSee('Da Acme');

        $this->assertSame([], $this->operations('viewerProjects'));
    }

    public function test_selects_project_reads_status_field_and_maps_only_clear_equivalents(): void
    {
        $connection = $this->connectGitHub($this->workspace);

        $this->post(route('integrations.boards.link', $connection), ['external_id' => 'PVT_1'])->assertSessionHas('status');

        $board = IntegrationBoard::sole();
        $this->assertSame(['saved' => 'o_todo', 'interview' => 'o_interview'], $board->status_map);
        $this->get(route('integrations.boards.show', $board))->assertSee('Sem opção equivalente para: Candidatura enviada');
        $this->assertSame([], $this->operations('updateField'), 'Projeto existente não pode ter as colunas alteradas.');
    }

    public function test_public_project_needs_confirmation(): void
    {
        $connection = $this->connectGitHub($this->workspace);
        $this->overrides['project'] = Http::response(['data' => ['node' => $this->project('PVT_1', 'Aberto', 'maria', public: true)]]);

        $this->post(route('integrations.boards.link', $connection), ['external_id' => 'PVT_1'])->assertSessionHas('error');
        $this->assertDatabaseCount('integration_boards', 0);

        $this->post(route('integrations.boards.link', $connection), ['external_id' => 'PVT_1', 'confirm_public' => '1']);
        $this->assertDatabaseCount('integration_boards', 1);
    }

    public function test_read_only_project_is_refused(): void
    {
        $connection = $this->connectGitHub($this->workspace);
        $this->overrides['project'] = Http::response(['data' => ['node' => $this->project('PVT_1', 'X', 'maria', canUpdate: false)]]);

        $this->post(route('integrations.boards.link', $connection), ['external_id' => 'PVT_1'])->assertSessionHas('error');
        $this->assertDatabaseCount('integration_boards', 0);
    }

    public function test_connecting_never_creates_a_project_and_creation_is_explicit(): void
    {
        $connection = $this->connectGitHub($this->workspace);
        $this->get(route('integrations.remote-boards', $connection));
        $this->assertSame([], $this->operations('createProject'));

        $this->post(route('integrations.boards.create', $connection), ['owner_id' => 'U_1', 'title' => 'Minhas Candidaturas — TI Vagas']);

        $this->assertSame(['ownerId' => 'U_1', 'title' => 'Minhas Candidaturas — TI Vagas'], $this->operations('createProject')[0]['variables']['input']);
        $options = $this->operations('updateField')[0]['variables']['input']['singleSelectOptions'];
        $this->assertSame(['Salva', 'Candidatura enviada', 'Teste técnico', 'Entrevista', 'Proposta', 'Encerrada'], array_column($options, 'name'));
        $this->assertSame([], IntegrationBoard::sole()->unmappedStatuses());
    }

    public function test_cannot_create_project_for_an_owner_not_offered(): void
    {
        $this->post(route('integrations.boards.create', $this->connectGitHub($this->workspace)), ['owner_id' => 'O_alheia', 'title' => 'X'])
            ->assertSessionHas('error');

        $this->assertSame([], $this->operations('createProject'));
    }

    public function test_column_setup_failure_keeps_the_created_project(): void
    {
        $this->overrides['updateField'] = $this->graphqlError('FORBIDDEN');

        $this->post(route('integrations.boards.create', $this->connectGitHub($this->workspace)), ['owner_id' => 'U_1', 'title' => 'Novo'])
            ->assertSessionHas('warnings');

        $this->assertDatabaseCount('integration_boards', 1);
    }

    public function test_new_project_without_status_field_gets_one(): void
    {
        $this->overrides['fields'] = Http::response(['data' => ['node' => ['fields' => ['nodes' => [[]]]]]]);
        $this->overrides['createField'] = Http::response(['data' => ['createProjectV2Field' => ['projectV2Field' => $this->statusField()]]]);

        $this->post(route('integrations.boards.create', $this->connectGitHub($this->workspace)), ['owner_id' => 'U_1', 'title' => 'Novo']);

        $input = $this->operations('createField')[0]['variables']['input'];
        $this->assertSame(['SINGLE_SELECT', 'Status'], [$input['dataType'], $input['name']]);
    }

    public function test_export_creates_draft_issue_with_application_data_and_status(): void
    {
        $board = $this->board($this->connectGitHub($this->workspace));
        $application = $this->application($this->workspace, ['salary' => 'R$ 4.000', 'notes' => 'Indicação da Ana', 'company' => 'Acme @everyone']);

        $this->post(route('applications.export', $application), ['board_id' => $board->id])->assertSessionHas('status');

        $input = $this->operations('createDraft')[0]['variables']['input'];
        $this->assertSame('PVT_1', $input['projectId']);
        $this->assertSame("Acme @\u{200B}everyone — Dev Júnior", $input['title']);
        foreach (['**Cargo:** Dev Júnior', 'https://acme.example/vaga/1', '**Fonte da oportunidade:** gupy', '**Adicionada em:**', 'R$ 4.000', 'Indicação da Ana', 'https://tivagas.test/candidaturas/'.$application->reference] as $expected) {
            $this->assertStringContainsString($expected, $input['body']);
        }
        $this->assertStringNotContainsString('Data da candidatura', $input['body']);
        $this->assertSame(['singleSelectOptionId' => 'o_todo'], $this->operations('updateStatus')[0]['variables']['input']['value']);

        $item = IntegrationItem::sole();
        $this->assertSame(['github', 'PVT_1', 'PVTI_1', 'DI_1', 'synced'], [$item->provider, $item->external_board_id, $item->external_item_id, $item->external_content_id, $item->sync_status]);
        $this->assertNotNull($item->synced_at);
        $this->assertDatabaseHas('integration_logs', ['action' => 'item.created', 'successful' => true]);
    }

    public function test_exporting_twice_does_not_duplicate(): void
    {
        $board = $this->board($this->connectGitHub($this->workspace));
        $application = $this->application($this->workspace);

        $this->post(route('applications.export', $application), ['board_id' => $board->id]);
        $this->post(route('applications.export', $application), ['board_id' => $board->id]);

        $this->assertCount(1, $this->operations('createDraft'));
        $this->assertDatabaseCount('integration_items', 1);
    }

    public function test_retry_after_ambiguous_failure_reuses_the_item_already_on_github(): void
    {
        $board = $this->board($this->connectGitHub($this->workspace));
        $application = $this->application($this->workspace);
        $this->overrides['createDraft'] = Http::response([], 502);
        $this->post(route('applications.export', $application), ['board_id' => $board->id]);
        $this->assertSame('failed', IntegrationItem::sole()->sync_status);

        $this->overrides['items'] = Http::response(['data' => ['node' => ['items' => $this->page([[
            'id' => 'PVTI_existing',
            'content' => ['__typename' => 'DraftIssue', 'id' => 'DI_existing', 'title' => 'x', 'body' => 'ver '.$application->referenceUrl()],
            'fieldValueByName' => null,
        ]])]]]);
        $this->post(route('applications.export', $application), ['board_id' => $board->id]);

        $this->assertCount(1, $this->operations('createDraft'));
        $this->assertSame('PVTI_existing', IntegrationItem::sole()->external_item_id);
    }

    public function test_moving_a_card_updates_only_boards_it_was_sent_to(): void
    {
        $board = $this->board($this->connectGitHub($this->workspace));
        $application = $this->application($this->workspace);

        $this->patch(route('applications.move', $application), ['status' => 'interview']);
        $this->assertSame([], $this->graphql, 'Sem envio explícito, nada vai para o GitHub.');

        $this->post(route('applications.export', $application), ['board_id' => $board->id]);
        $this->graphql = [];
        $this->patch(route('applications.move', $application), ['status' => 'saved']);

        $this->assertCount(1, $this->operations('updateStatus'));
        $this->assertSame('o_todo', $this->operations('updateStatus')[0]['variables']['input']['value']['singleSelectOptionId']);
    }

    public function test_unmapped_status_is_saved_locally_and_reported(): void
    {
        $board = $this->board($this->connectGitHub($this->workspace));
        $application = $this->application($this->workspace);
        $this->post(route('applications.export', $application), ['board_id' => $board->id]);
        $this->graphql = [];

        $this->patch(route('applications.move', $application), ['status' => 'offer'])->assertSessionHas('warnings');

        $this->assertSame('offer', $application->refresh()->status->value);
        $this->assertSame([], $this->operations('updateStatus'));
        $this->assertSame('unmapped', IntegrationItem::sole()->sync_status);
    }

    public function test_marking_as_applied_records_the_date_and_updates_the_content(): void
    {
        $board = $this->board($this->connectGitHub($this->workspace), ['status_map' => ['saved' => 'o_todo', 'applied' => 'o_interview']]);
        $application = $this->application($this->workspace);
        $this->post(route('applications.export', $application), ['board_id' => $board->id]);

        $this->patch(route('applications.move', $application), ['status' => 'applied']);

        $this->assertNotNull($application->refresh()->applied_at);
        $this->assertStringContainsString('Data da candidatura', $this->operations('updateDraft')[0]['variables']['input']['body']);
    }

    public function test_editing_updates_the_draft_issue(): void
    {
        $board = $this->board($this->connectGitHub($this->workspace));
        $application = $this->application($this->workspace);
        $this->post(route('applications.export', $application), ['board_id' => $board->id]);

        $this->put(route('applications.update', $application), ['company' => 'Acme', 'title' => 'Dev Pleno']);

        $input = $this->operations('updateDraft')[0]['variables']['input'];
        $this->assertSame(['DI_1', 'Acme — Dev Pleno'], [$input['draftIssueId'], $input['title']]);
    }

    public function test_content_is_not_pushed_to_a_project_that_became_public(): void
    {
        $board = $this->board($this->connectGitHub($this->workspace));
        $application = $this->application($this->workspace);
        $this->post(route('applications.export', $application), ['board_id' => $board->id]);
        $this->overrides['project'] = Http::response(['data' => ['node' => $this->project('PVT_1', 'Pessoal', 'maria', public: true)]]);

        $this->put(route('applications.update', $application), ['company' => 'Acme', 'title' => 'Dev', 'notes' => 'privado'])->assertSessionHas('warnings');

        $this->assertSame([], $this->operations('updateDraft'));
    }

    public function test_item_deleted_on_github_is_marked_and_can_be_sent_again(): void
    {
        $board = $this->board($this->connectGitHub($this->workspace));
        $application = $this->application($this->workspace);
        $this->post(route('applications.export', $application), ['board_id' => $board->id]);

        $this->overrides['updateStatus'] = $this->graphqlError('NOT_FOUND');
        $this->overrides['item'] = $this->graphqlError('NOT_FOUND');
        $this->patch(route('applications.move', $application), ['status' => 'interview'])->assertSessionHas('warnings');
        $this->assertSame('removed', IntegrationItem::sole()->sync_status);

        unset($this->overrides['updateStatus']);
        $this->post(route('applications.export', $application), ['board_id' => $board->id]);
        $this->assertCount(2, $this->operations('createDraft'));
        $this->assertSame('synced', IntegrationItem::sole()->sync_status);
        $this->assertDatabaseCount('integration_items', 1);
    }

    public function test_graphql_failure_keeps_the_application_and_allows_resync(): void
    {
        $board = $this->board($this->connectGitHub($this->workspace));
        $application = $this->application($this->workspace);
        $this->post(route('applications.export', $application), ['board_id' => $board->id]);

        $this->overrides['updateStatus'] = $this->graphqlError('INTERNAL', 'detalhe interno');
        $this->patch(route('applications.move', $application), ['status' => 'interview'])->assertSessionHas('warnings');
        $this->assertSame('interview', $application->refresh()->status->value);
        $this->assertSame('failed', IntegrationItem::sole()->sync_status);
        $this->assertStringNotContainsString('detalhe interno', IntegrationItem::sole()->last_error);

        unset($this->overrides['updateStatus']);
        $this->post(route('applications.resync', $application))->assertSessionHas('status');
        $this->assertSame('synced', IntegrationItem::sole()->sync_status);
    }

    public function test_resync_of_a_deleted_draft_marks_it_removed(): void
    {
        [$application, $board] = $this->exported();
        $this->overrides['updateDraft'] = $this->graphqlError('NOT_FOUND');
        $this->overrides['item'] = Http::response(['data' => ['node' => null]]);

        $this->post(route('applications.resync', $application))->assertSessionHas('warnings');

        $this->assertSame('removed', IntegrationItem::sole()->sync_status);
        $this->post(route('applications.export', $application), ['board_id' => $board->id]);
        $this->assertCount(2, $this->operations('createDraft'));
    }

    public function test_draft_converted_to_issue_keeps_status_in_sync_without_duplicating(): void
    {
        [$application] = $this->exported();
        $this->overrides['updateDraft'] = $this->graphqlError('NOT_FOUND');
        $this->overrides['item'] = Http::response(['data' => ['node' => ['id' => 'PVTI_1', 'content' => []]]]);
        $this->graphql = [];

        $this->post(route('applications.resync', $application));

        $this->assertCount(1, $this->operations('updateStatus'));
        $this->assertSame(['synced', null], [IntegrationItem::sole()->sync_status, IntegrationItem::sole()->external_content_id]);
    }

    public function test_later_edit_does_not_hide_a_failed_status_update(): void
    {
        [$application] = $this->exported();
        $this->overrides['updateStatus'] = Http::response([], 502);
        $this->patch(route('applications.move', $application), ['status' => 'interview']);

        $this->put(route('applications.update', $application), ['company' => 'Acme', 'title' => 'Dev', 'notes' => 'n']);
        $this->assertSame('failed', IntegrationItem::sole()->sync_status);

        unset($this->overrides['updateStatus']);
        $this->graphql = [];
        $this->put(route('applications.update', $application), ['company' => 'Acme', 'title' => 'Dev', 'notes' => 'outra']);
        $this->assertSame('o_interview', $this->operations('updateStatus')[0]['variables']['input']['value']['singleSelectOptionId']);
        $this->assertSame('synced', IntegrationItem::sole()->sync_status);
    }

    /** @return array{0: JobApplication, 1: IntegrationBoard} */
    private function exported(): array
    {
        $board = $this->board($this->connectGitHub($this->workspace));
        $application = $this->application($this->workspace);
        $this->post(route('applications.export', $application), ['board_id' => $board->id]);

        return [$application, $board];
    }

    public function test_insufficient_permissions_are_explained(): void
    {
        $board = $this->board($this->connectGitHub($this->workspace));
        $application = $this->application($this->workspace);
        $this->overrides['createDraft'] = $this->graphqlError('INSUFFICIENT_SCOPES');

        $this->post(route('applications.export', $application), ['board_id' => $board->id]);

        $this->assertStringContainsString('Permissões insuficientes', IntegrationItem::sole()->last_error);
    }

    public function test_rate_limit_stops_further_requests_until_it_expires(): void
    {
        $connection = $this->connectGitHub($this->workspace);
        $this->overrides['viewerProjects'] = Http::response(['message' => 'You have exceeded a secondary rate limit'], 403, ['Retry-After' => '120']);

        $this->get(route('integrations.remote-boards', $connection))->assertSessionHas('error', fn (string $message) => str_contains($message, '2 minuto'));
        $sent = count($this->graphql);
        $this->get(route('integrations.remote-boards', $connection))->assertSessionHas('error');
        $this->assertCount($sent, $this->graphql);

        unset($this->overrides['viewerProjects']);
        $this->travel(3)->minutes();
        $this->get(route('integrations.remote-boards', $connection))->assertOk();
    }

    public function test_primary_rate_limit_in_a_200_response_is_detected(): void
    {
        $this->overrides['viewerProjects'] = Http::response(['errors' => [['type' => 'RATE_LIMITED', 'message' => 'API rate limit exceeded']]], 200, ['X-RateLimit-Remaining' => '0', 'X-RateLimit-Reset' => (string) (now()->timestamp + 600)]);

        $this->get(route('integrations.remote-boards', $this->connectGitHub($this->workspace)))
            ->assertSessionHas('error', fn (string $message) => str_contains($message, '10 minuto'));
    }

    public function test_reconnecting_relinks_exported_items_without_duplicating(): void
    {
        $connection = $this->connectGitHub($this->workspace);
        $application = $this->application($this->workspace);
        $this->post(route('applications.export', $application), ['board_id' => $this->board($connection)->id]);
        $this->delete(route('integrations.disconnect', $connection));
        $this->assertNull(IntegrationItem::sole()->integration_board_id);

        $connection = $this->connectGitHub($this->workspace);
        $this->post(route('integrations.boards.link', $connection), ['external_id' => 'PVT_1']);
        $board = IntegrationBoard::sole();
        $this->assertSame($board->id, IntegrationItem::sole()->integration_board_id);

        $this->post(route('applications.export', $application), ['board_id' => $board->id]);
        $this->assertCount(1, $this->operations('createDraft'));
    }

    public function test_mapping_accepts_only_existing_options_and_lists_items(): void
    {
        $board = $this->board($this->connectGitHub($this->workspace));

        $this->put(route('integrations.boards.mapping', $board), ['map' => ['offer' => 'o_todo', 'closed' => 'inexistente']]);
        $this->assertSame(['offer' => 'o_todo'], array_filter($board->refresh()->status_map));

        // "Não sincronizar" não volta sozinho ao atualizar as colunas.
        $this->post(route('integrations.boards.refresh', $board));
        $this->assertNull($board->refresh()->status_map['interview']);

        $this->get(route('integrations.boards.show', ['board' => $board, 'itens' => 1]))->assertOk()->assertSee('Itens (0)');
    }

    public function test_cannot_export_to_another_users_board(): void
    {
        $board = $this->board($this->connectGitHub($this->newWorkspace()));

        $this->post(route('applications.export', $this->application($this->workspace)), ['board_id' => $board->id])->assertNotFound();
        $this->assertSame([], $this->graphql);
    }
}
