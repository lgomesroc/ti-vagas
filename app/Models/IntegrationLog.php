<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrationLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'job_application_id', 'provider', 'action', 'successful', 'message'];

    protected function casts(): array
    {
        return ['successful' => 'boolean', 'created_at' => 'datetime'];
    }

    public static function record(int $userId, string $provider, string $action, bool $successful, ?string $message = null, ?int $applicationId = null): void
    {
        self::query()->create([
            'user_id' => $userId,
            'job_application_id' => $applicationId,
            'provider' => $provider,
            'action' => $action,
            'successful' => $successful,
            'message' => $message === null ? null : mb_substr($message, 0, 500),
        ]);
    }
}
