<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobApplication extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'vacancy_id', 'company', 'title', 'job_url', 'source', 'salary', 'notes', 'status', 'applied_at',
    ];

    protected $attributes = ['status' => 'saved'];

    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
            'applied_at' => 'date',
        ];
    }

    /** @return list<string> */
    public function uniqueIds(): array
    {
        return ['reference'];
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    public function referenceUrl(): string
    {
        return rtrim((string) config('app.url'), '/').'/candidaturas/'.$this->reference;
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function integrationItems(): HasMany
    {
        return $this->hasMany(IntegrationItem::class);
    }
}
