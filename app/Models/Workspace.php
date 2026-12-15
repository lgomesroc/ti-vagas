<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Workspace extends Model
{
    public const COOKIE = 'tv_workspace';

    protected $fillable = ['token_hash', 'last_seen_at'];

    protected function casts(): array
    {
        return ['last_seen_at' => 'datetime'];
    }

    /** Segredo em texto puro: existe só na criação, nunca é gravado. */
    public ?string $plainToken = null;

    public static function start(): self
    {
        $token = Str::random(48);
        $workspace = self::query()->create(['token_hash' => self::hash($token), 'last_seen_at' => now()]);
        $workspace->plainToken = $token;

        return $workspace;
    }

    public static function findByToken(?string $token): ?self
    {
        if (! is_string($token) || strlen($token) !== 48) {
            return null;
        }

        return self::query()->where('token_hash', self::hash($token))->first();
    }

    private static function hash(string $token): string
    {
        return hash('sha256', $token);
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function integrationConnections(): HasMany
    {
        return $this->hasMany(IntegrationConnection::class);
    }
}
