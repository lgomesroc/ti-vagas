<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IntegrationConnection extends Model
{
    protected $fillable = [
        'provider', 'auth_type', 'external_user_id', 'external_login', 'access_token',
        'refresh_token', 'expires_at', 'refresh_expires_at', 'scopes', 'needs_reauthorization',
    ];

    protected $hidden = ['access_token', 'refresh_token'];

    protected function casts(): array
    {
        return [
            // Cifrados com APP_KEY; nunca ficam em texto puro no banco.
            'access_token' => 'encrypted',
            'refresh_token' => 'encrypted',
            'expires_at' => 'datetime',
            'refresh_expires_at' => 'datetime',
            'needs_reauthorization' => 'boolean',
        ];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function boards(): HasMany
    {
        return $this->hasMany(IntegrationBoard::class);
    }
}
