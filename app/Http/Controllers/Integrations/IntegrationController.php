<?php

namespace App\Http\Controllers\Integrations;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Integrations\Exceptions\IntegrationException;
use App\Integrations\GitHub\GitHubOAuth;
use App\Models\IntegrationBoard;
use App\Models\IntegrationConnection;
use App\Models\IntegrationLog;
use App\Services\Applications\BoardLinker;
use App\Services\Applications\CurrentWorkspace;
use App\Services\Applications\ProviderRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IntegrationController extends Controller
{
    public function __construct(
        private readonly ProviderRegistry $providers,
        private readonly BoardLinker $linker,
        private readonly CurrentWorkspace $workspace,
    ) {}

    public function index(Request $request, GitHubOAuth $oauth): View
    {
        return view('integrations.index', [
            'connections' => $this->workspace->get()?->integrationConnections()->with('boards')->get() ?? collect(),
            'githubTypes' => $oauth->enabledTypes(),
            'githubAppSlug' => config('integrations.github.github_app.slug'),
            'logs' => $this->workspace->get() === null ? collect() : IntegrationLog::query()->where('workspace_id', $this->workspace->get()->id)
                ->latest('created_at')->latest('id')->limit(15)->get(),
        ]);
    }

    public function disconnect(Request $request, IntegrationConnection $connection): RedirectResponse
    {
        $this->authorizeConnection($request, $connection);
        $revoked = true;

        try {
            $this->providers->get($connection->provider)->revoke($connection);
        } catch (IntegrationException) {
            $revoked = false;
        }

        // Os tokens são apagados mesmo se a revogação remota falhar.
        $connection->delete();
        IntegrationLog::record($connection->workspace_id, $connection->provider, 'disconnected', $revoked);

        return redirect()->route('integrations.index')->with($revoked
            ? ['status' => 'Conta desconectada e acesso revogado.']
            : ['error' => 'Conta desconectada no TI Vagas, mas o GitHub não confirmou a revogação. Revogue também em github.com/settings/applications.']);
    }

    public function remoteBoards(Request $request, IntegrationConnection $connection): View|RedirectResponse
    {
        $this->authorizeConnection($request, $connection);

        return $this->guard(fn (): View => view('integrations.remote-boards', [
            'connection' => $connection,
            'linked' => $connection->boards()->pluck('external_id')->all(),
        ] + $this->providers->get($connection->provider)->listBoards($connection)));
    }

    public function linkBoard(Request $request, IntegrationConnection $connection): RedirectResponse
    {
        $this->authorizeConnection($request, $connection);
        $data = $request->validate([
            'external_id' => ['required', 'string', 'max:255'],
            'confirm_public' => ['nullable', 'boolean'],
        ]);

        return $this->guard(function () use ($request, $connection, $data): RedirectResponse {
            $provider = $this->providers->get($connection->provider);
            $remote = $provider->board($connection, $data['external_id']);

            if (! $remote->canUpdate) {
                return back()->with('error', 'Você não tem permissão de escrita neste projeto.');
            }

            if ($remote->isPublic && ! $request->boolean('confirm_public')) {
                return back()->with('error', "“{$remote->title}” é público: empresa, salário e observações ficariam visíveis a qualquer pessoa. Marque a confirmação para usar mesmo assim.");
            }

            $board = $this->linker->link($connection, $remote, $provider->statusField($connection, $remote->id));
            IntegrationLog::record($connection->workspace_id, $connection->provider, 'board.selected', true, $remote->title);

            return redirect()->route('integrations.boards.show', $board)->with('status', 'Projeto selecionado.');
        });
    }

    /** Criação opcional, somente a pedido do usuário. */
    public function createBoard(Request $request, IntegrationConnection $connection): RedirectResponse
    {
        $this->authorizeConnection($request, $connection);
        $data = $request->validate([
            'owner_id' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:100'],
        ]);

        return $this->guard(function () use ($connection, $data): RedirectResponse {
            $provider = $this->providers->get($connection->provider);
            $owners = array_column($provider->listBoards($connection)['owners'], 'id');

            if (! in_array($data['owner_id'], $owners, true)) {
                return back()->with('error', 'Você não pode criar projetos nesse destino.');
            }

            $remote = $provider->createBoard($connection, $data['owner_id'], $data['title']);
            IntegrationLog::record($connection->workspace_id, $connection->provider, 'board.created', true, $remote->title);

            // O projeto já existe: uma falha nas colunas não pode levar a criar outro.
            try {
                $field = $provider->configureNewBoard($connection, $remote->id);
                $warning = null;
            } catch (IntegrationException $exception) {
                $field = null;
                $warning = "O projeto foi criado, mas as colunas não puderam ser configuradas: {$exception->getMessage()} Use “Atualizar colunas”.";
            }

            $board = $this->linker->link($connection, $remote, $field);

            return redirect()->route('integrations.boards.show', $board)
                ->with('status', 'Projeto criado e selecionado.')
                ->with('warnings', array_filter([$warning]));
        });
    }

    public function showBoard(Request $request, IntegrationBoard $board): View
    {
        $this->authorizeBoard($request, $board);
        $items = null;
        $itemsError = null;

        // Consultado sob demanda para não gastar o limite da API.
        if ($request->boolean('itens')) {
            try {
                $items = $this->providers->get($board->connection->provider)->listItems($board->connection, $board->external_id);
            } catch (IntegrationException $exception) {
                $itemsError = $exception->getMessage();
            }
        }

        return view('integrations.board', [
            'board' => $board,
            'statuses' => ApplicationStatus::cases(),
            'items' => $items,
            'itemsError' => $itemsError,
        ]);
    }

    public function updateMapping(Request $request, IntegrationBoard $board): RedirectResponse
    {
        $this->authorizeBoard($request, $board);
        $data = $request->validate(['map' => ['present', 'array']]);
        $map = [];

        foreach (ApplicationStatus::cases() as $status) {
            $option = $data['map'][$status->value] ?? null;

            $map[$status->value] = is_string($option) && array_key_exists($option, $board->status_options ?? []) ? $option : null;
        }

        $board->update(['status_map' => $map]);

        return back()->with('status', 'Mapeamento salvo.');
    }

    public function refreshBoard(Request $request, IntegrationBoard $board): RedirectResponse
    {
        $this->authorizeBoard($request, $board);

        return $this->guard(function () use ($board): RedirectResponse {
            $field = $this->providers->get($board->connection->provider)->statusField($board->connection, $board->external_id);
            $this->linker->applyStatusField($board, $field);

            return back()->with('status', 'Colunas atualizadas a partir do GitHub.');
        });
    }

    public function removeBoard(Request $request, IntegrationBoard $board): RedirectResponse
    {
        $this->authorizeBoard($request, $board);
        $board->delete();

        return redirect()->route('integrations.index')->with('status', 'Projeto removido do TI Vagas. Nada foi apagado no GitHub.');
    }

    /** Apaga o espaço deste navegador: candidaturas, vínculos e acessos. Sem senha: quem tem o cookie é o dono. */
    public function erase(Request $request): RedirectResponse
    {
        $workspace = $this->workspace->get();

        if ($workspace !== null) {
            foreach ($workspace->integrationConnections as $connection) {
                try {
                    $this->providers->get($connection->provider)->revoke($connection);
                } catch (IntegrationException) {
                    // Apagar os dados não depende do serviço externo.
                }
            }

            $workspace->delete();
            $this->workspace->forget();
        }

        return redirect()->route('vacancies.index');
    }

    private function guard(callable $action): View|RedirectResponse
    {
        try {
            return $action();
        } catch (IntegrationException $exception) {
            return redirect()->route('integrations.index')->with('error', $exception->getMessage());
        }
    }

    private function authorizeConnection(Request $request, IntegrationConnection $connection): void
    {
        abort_unless($this->workspace->get() !== null && $connection->workspace_id === $this->workspace->get()->id, 404);
    }

    private function authorizeBoard(Request $request, IntegrationBoard $board): void
    {
        $this->authorizeConnection($request, $board->connection);
    }
}
