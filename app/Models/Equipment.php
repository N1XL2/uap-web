<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipment';

    protected $fillable = [
        'uuid',
        'slug',
        'name',
        'description',
        'stock',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $equipment): void {
            if (empty($equipment->uuid)) {
                $equipment->uuid = (string) Str::uuid();
            }
            if (empty($equipment->slug) && ! empty($equipment->name)) {
                $equipment->slug = Str::slug($equipment->name) . '-' . Str::random(6);
            }
        });
    }

    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class);
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
