<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntegrationItem extends Model
{
    public const PENDING = 'pending';

    public const SYNCED = 'synced';

    public const FAILED = 'failed';

    public const UNMAPPED = 'unmapped';

    public const REMOVED = 'removed';

    protected $fillable = [
        'integration_board_id', 'provider', 'external_board_id', 'external_item_id',
        'external_content_id', 'sync_status', 'last_error', 'synced_at',
    ];

    protected function casts(): array
    {
        return ['synced_at' => 'datetime'];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class, 'job_application_id');
    }

    public function board(): BelongsTo
    {
        return $this->belongsTo(IntegrationBoard::class, 'integration_board_id');
    }
}
