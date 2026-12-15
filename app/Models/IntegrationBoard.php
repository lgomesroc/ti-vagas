<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntegrationBoard extends Model
{
    protected $fillable = [
        'external_id', 'title', 'url', 'owner_login', 'is_public',
        'status_field_id', 'status_options', 'status_map',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'status_options' => 'array',
            'status_map' => 'array',
        ];
    }

    public function connection(): BelongsTo
    {
        return $this->belongsTo(IntegrationConnection::class, 'integration_connection_id');
    }

    /** Opção externa configurada para o status, somente se ainda existir no quadro. */
    public function optionFor(ApplicationStatus $status): ?string
    {
        $option = $this->status_map[$status->value] ?? null;

        return $option !== null && array_key_exists($option, $this->status_options ?? []) ? $option : null;
    }

    /** @return list<ApplicationStatus> */
    public function unmappedStatuses(): array
    {
        return array_values(array_filter(
            ApplicationStatus::cases(),
            fn (ApplicationStatus $status): bool => $this->optionFor($status) === null,
        ));
    }
}
