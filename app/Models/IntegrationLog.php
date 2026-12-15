<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrationLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['workspace_id', 'job_application_id', 'provider', 'action', 'successful', 'message'];

    protected function casts(): array
    {
        return ['successful' => 'boolean', 'created_at' => 'datetime'];
    }

    public static function record(int $workspaceId, string $provider, string $action, bool $successful, ?string $message = null, ?int $applicationId = null): void
    {
        self::query()->create([
            'workspace_id' => $workspaceId,
            'job_application_id' => $applicationId,
            'provider' => $provider,
            'action' => $action,
            'successful' => $successful,
            'message' => $message === null ? null : mb_substr($message, 0, 500),
        ]);
    }
}
