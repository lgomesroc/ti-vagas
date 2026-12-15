<?php

namespace App\Services\Applications;

use App\Integrations\Data\ApplicationCard;
use App\Integrations\Data\RemoteItem;
use App\Integrations\Exceptions\IntegrationException;
use App\Integrations\Exceptions\ResourceNotFoundException;
use App\Models\IntegrationBoard;
use App\Models\IntegrationItem;
use App\Models\IntegrationLog;
use App\Models\JobApplication;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;

/**
 * Sincronização de mão única, iniciada pelo TI Vagas: o banco interno é a fonte
 * principal. Só recebem atualizações os quadros para os quais o usuário enviou
 * a candidatura explicitamente.
 */
class ApplicationSyncService
{
    public function __construct(private readonly ProviderRegistry $providers) {}

    /** @return string aviso para o usuário */
    public function export(JobApplication $application, IntegrationBoard $board): string
    {
        $connection = $board->connection;
        $provider = $this->providers->get($connection->provider);

        return $this->locked($application, $board->external_id, function () use ($application, $board, $connection, $provider): string {
            $item = $application->integrationItems()->firstOrNew([
                'provider' => $connection->provider,
                'external_board_id' => $board->external_id,
            ]);

            if ($item->external_item_id !== null && $item->sync_status !== IntegrationItem::REMOVED) {
                return "Esta candidatura já está em “{$board->title}”; nada foi duplicado.";
            }

            // Uma tentativa anterior pode ter criado o item antes de falhar.
            $isRetry = $item->exists;
            $item->fill(['integration_board_id' => $board->id, 'sync_status' => IntegrationItem::PENDING])->save();

            try {
                $this->assertVisibilityUnchanged($board);

                $card = ApplicationCard::fromApplication($application->refresh());
                $remote = $isRetry ? $provider->findItem($connection, $board->external_id, $card->referenceUrl) : null;
                $found = $remote !== null;
                $remote ??= $provider->createItem($connection, $board->external_id, $card);

                // Grava o ID antes de qualquer outra chamada que possa falhar.
                $item->fill(['external_item_id' => $remote->itemId, 'external_content_id' => $remote->contentId])->save();
                $this->log($item, $found ? 'item.relinked' : 'item.created', true);

                if ($found) {
                    $provider->updateItem($connection, $board->external_id, $remote, $card);
                }
            } catch (IntegrationException $exception) {
                $this->fail($item, 'item.create', $exception);

                return "Não foi possível enviar para “{$board->title}”: {$exception->getMessage()}";
            }

            return $this->apply($application, $item, content: false, status: true) ?? "Candidatura enviada para “{$board->title}”.";
        });
    }

    /**
     * Propaga uma alteração local para os quadros onde a candidatura já está.
     *
     * @return list<string> avisos das sincronizações que não foram concluídas
     */
    public function propagate(JobApplication $application, bool $status, bool $content): array
    {
        $warnings = [];

        foreach ($application->integrationItems()->with('board.connection')->get() as $item) {
            if ($item->external_item_id === null || $item->sync_status === IntegrationItem::REMOVED) {
                continue;
            }

            if ($item->board === null) {
                $warnings[] = 'Um quadro desconectado não foi atualizado.';

                continue;
            }

            $warning = $this->locked($application, $item->external_board_id, function () use ($application, $item, $status, $content): ?string {
                $application->refresh();
                $item->refresh()->load('board.connection');

                // Com algo pendente não se sabe o que ficou para trás: envia tudo.
                $pending = in_array($item->sync_status, [IntegrationItem::FAILED, IntegrationItem::UNMAPPED], true);

                return $this->apply($application, $item, content: $content || $pending, status: $status || $pending);
            });

            if ($warning !== null) {
                $warnings[] = $warning;
            }
        }

        return $warnings;
    }

    /** Só marca como sincronizada quando tudo o que foi tentado deu certo. */
    private function apply(JobApplication $application, IntegrationItem $item, bool $content, bool $status): ?string
    {
        $board = $item->board;
        $provider = $this->providers->get($item->provider);
        $errors = [];
        $notes = [];
        $unmapped = null;

        if ($content) {
            try {
                $this->assertVisibilityUnchanged($board);
                $provider->updateItem(
                    $board->connection,
                    $board->external_id,
                    new RemoteItem($item->external_item_id, $item->external_content_id),
                    ApplicationCard::fromApplication($application),
                );
                $this->log($item, 'item.updated', true);
            } catch (ResourceNotFoundException $exception) {
                $remote = $this->lookUp($item);

                if ($remote === null) {
                    return $this->markRemoved($item);
                }

                if ($remote instanceof RemoteItem && $remote->contentId === null) {
                    // Convertido em Issue: o item continua, só o texto deixa de ser nosso.
                    $item->update(['external_content_id' => null]);
                    $notes[] = 'O rascunho virou Issue no GitHub; o texto não é mais atualizado pelo TI Vagas.';
                } else {
                    $errors[] = $this->errorFrom($item, 'item.update', $remote instanceof IntegrationException ? $remote : $exception);
                }
            } catch (IntegrationException $exception) {
                $errors[] = $this->errorFrom($item, 'item.update', $exception);
            }
        }

        if ($status) {
            $option = $board->optionFor($application->status);

            if ($board->status_field_id === null || $option === null) {
                $unmapped = "Sem opção equivalente a “{$application->status->label()}”. Configure o mapeamento de status.";
                $this->log($item, 'status.unmapped', false, $unmapped);
            } else {
                try {
                    $provider->updateStatus($board->connection, $board->external_id, $item->external_item_id, $board->status_field_id, $option);
                    $this->log($item, 'status.updated', true);
                } catch (ResourceNotFoundException) {
                    // Item, campo ou opção sumiram. Só é "removido" se o item não existir mesmo.
                    $remote = $this->lookUp($item);

                    if ($remote === null) {
                        return $this->markRemoved($item);
                    }

                    $errors[] = $this->errorFrom($item, 'status.update', $remote instanceof IntegrationException
                        ? $remote
                        : new IntegrationException('Atualize as colunas na tela do projeto e sincronize novamente.'));
                } catch (IntegrationException $exception) {
                    $errors[] = $this->errorFrom($item, 'status.update', $exception);
                }
            }
        }

        $problems = array_values(array_filter([...$errors, $unmapped]));
        $item->update([
            'sync_status' => match (true) {
                $errors !== [] => IntegrationItem::FAILED,
                $unmapped !== null => IntegrationItem::UNMAPPED,
                default => IntegrationItem::SYNCED,
            },
            'last_error' => $problems === [] ? null : implode(' ', $problems),
            'synced_at' => $errors === [] ? now() : $item->synced_at,
        ]);

        $messages = [...$problems, ...$notes];

        return $messages === [] ? null : "“{$board->title}”: ".implode(' ', $messages);
    }

    /** @return RemoteItem|IntegrationException|null null quando o item não existe mais */
    private function lookUp(IntegrationItem $item): RemoteItem|IntegrationException|null
    {
        try {
            return $this->providers->get($item->provider)->item($item->board->connection, $item->external_item_id);
        } catch (IntegrationException $exception) {
            return $exception;
        }
    }

    private function markRemoved(IntegrationItem $item): string
    {
        $message = "O item não está mais em “{$item->board->title}”. Envie novamente se quiser recriá-lo.";
        $item->update(['sync_status' => IntegrationItem::REMOVED, 'external_item_id' => null, 'external_content_id' => null, 'last_error' => $message]);
        $this->log($item, 'item.removed', false, $message);

        return $message;
    }

    private function errorFrom(IntegrationItem $item, string $action, IntegrationException $exception): string
    {
        $this->log($item, $action, false, $exception->getMessage());

        return $exception->getMessage();
    }

    /** O usuário confirmou enviar dados a um projeto privado; se virou público, pergunta de novo. */
    private function assertVisibilityUnchanged(IntegrationBoard $board): void
    {
        $remote = $this->providers->get($board->connection->provider)->board($board->connection, $board->external_id);

        if ($remote->isPublic && ! $board->is_public) {
            throw new IntegrationException('O projeto passou a ser público. Selecione-o novamente para confirmar o envio.');
        }
    }

    private function locked(JobApplication $application, string $boardId, callable $callback): mixed
    {
        try {
            return Cache::lock("sync:{$application->id}:".sha1($boardId), 90)->block(20, $callback);
        } catch (LockTimeoutException) {
            return 'Já existe uma sincronização desta candidatura em andamento.';
        }
    }

    private function fail(IntegrationItem $item, string $action, IntegrationException $exception): void
    {
        $item->update(['sync_status' => IntegrationItem::FAILED, 'last_error' => $exception->getMessage()]);
        $this->log($item, $action, false, $exception->getMessage());
    }

    private function log(IntegrationItem $item, string $action, bool $successful, ?string $message = null): void
    {
        $application = $item->application;

        IntegrationLog::record($application->workspace_id, $item->provider, $action, $successful, $message, $application->id);
    }
}
