<?php

namespace App\Integrations\Contracts;

use App\Integrations\Data\ApplicationCard;
use App\Integrations\Data\RemoteBoard;
use App\Integrations\Data\RemoteItem;
use App\Integrations\Data\RemoteOwner;
use App\Integrations\Data\RemoteStatusField;
use App\Models\IntegrationConnection;

/**
 * Contrato comum dos quadros externos. A candidatura, o Kanban e a
 * sincronização falam apenas com esta interface; Trello e Jira entram como
 * novas implementações registradas em config/integrations.php.
 */
interface TaskBoardProvider
{
    public function label(): string;

    /** @return array{boards: list<RemoteBoard>, owners: list<RemoteOwner>, warnings: list<string>} */
    public function listBoards(IntegrationConnection $connection): array;

    public function board(IntegrationConnection $connection, string $boardId): RemoteBoard;

    public function statusField(IntegrationConnection $connection, string $boardId): ?RemoteStatusField;

    public function createBoard(IntegrationConnection $connection, string $ownerId, string $title): RemoteBoard;

    /** Configura as colunas de um quadro recém-criado pelo TI Vagas. */
    public function configureNewBoard(IntegrationConnection $connection, string $boardId): ?RemoteStatusField;

    public function createItem(IntegrationConnection $connection, string $boardId, ApplicationCard $card): RemoteItem;

    public function updateItem(IntegrationConnection $connection, string $boardId, RemoteItem $item, ApplicationCard $card): void;

    public function updateStatus(IntegrationConnection $connection, string $boardId, string $itemId, string $fieldId, string $optionId): void;

    /** Localiza um item já criado pelo link de referência, para não duplicar. */
    public function findItem(IntegrationConnection $connection, string $boardId, string $referenceUrl): ?RemoteItem;

    /** Item pelo identificador; null se não existe mais. contentId nulo: texto não editável. */
    public function item(IntegrationConnection $connection, string $itemId): ?RemoteItem;

    /** @return list<array{id: string, title: string, status: ?string, type: string, body: string}> */
    public function listItems(IntegrationConnection $connection, string $boardId): array;

    /** Revoga a autorização no serviço externo. */
    public function revoke(IntegrationConnection $connection): void;
}
