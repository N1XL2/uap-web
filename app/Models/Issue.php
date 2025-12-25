<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'equipment_id',
        'quantity',
        'issued_to',
        'notes',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $issue): void {
            if (empty($issue->uuid)) {
                $issue->uuid = (string) Str::uuid();
            }
        });
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
