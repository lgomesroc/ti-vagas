<?php

namespace App\Services\Applications;

use App\Enums\ApplicationStatus;
use App\Integrations\Data\RemoteBoard;
use App\Integrations\Data\RemoteStatusField;
use App\Models\IntegrationBoard;
use App\Models\IntegrationConnection;
use App\Models\IntegrationItem;
use Illuminate\Support\Str;

/** Grava o quadro escolhido e o mapeamento entre status e opções externas. */
class BoardLinker
{
    public function link(IntegrationConnection $connection, RemoteBoard $remote, ?RemoteStatusField $field): IntegrationBoard
    {
        $board = $connection->boards()->firstOrNew(['external_id' => $remote->id]);
        $board->fill([
            'title' => $remote->title,
            'url' => $remote->url,
            'owner_login' => $remote->ownerLogin,
            'is_public' => $remote->isPublic,
        ]);
        $this->applyStatusField($board, $field);

        // Candidaturas enviadas antes de uma desconexão voltam a apontar para o quadro.
        IntegrationItem::query()
            ->whereNull('integration_board_id')
            ->where('provider', $connection->provider)
            ->where('external_board_id', $remote->id)
            ->whereHas('application', fn ($query) => $query->where('workspace_id', $connection->workspace_id))
            ->update(['integration_board_id' => $board->id]);

        return $board;
    }

    /** Preserva escolhas ainda válidas e só completa o que falta por equivalência de nome. */
    public function applyStatusField(IntegrationBoard $board, ?RemoteStatusField $field): void
    {
        $options = $field?->options ?? [];
        $map = array_filter(
            $board->status_map ?? [],
            fn (?string $option): bool => $option === null || array_key_exists($option, $options),
        );
        $normalize = fn (string $name): string => trim(Str::lower(Str::ascii($name)));

        foreach (ApplicationStatus::cases() as $status) {
            // null é escolha do usuário (não sincronizar) e é preservado.
            if (array_key_exists($status->value, $map)) {
                continue;
            }

            foreach ($options as $id => $name) {
                if (in_array($normalize($name), $status->synonyms(), true)) {
                    $map[$status->value] = (string) $id;
                    break;
                }
            }
        }

        $board->fill([
            'status_field_id' => $field?->id,
            'status_options' => $options,
            'status_map' => $map,
        ])->save();
    }
}
