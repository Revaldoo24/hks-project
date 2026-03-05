<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'subholding_id',
        'placement',
        'title',
        'subtitle',
        'image_path',
        'video_url',
        'link_url',
        'starts_at',
        'ends_at',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'title' => 'array',
        'subtitle' => 'array',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function subholding(): BelongsTo
    {
        return $this->belongsTo(Subholding::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(function (Builder $subQuery): void {
                $subQuery->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function (Builder $subQuery): void {
                $subQuery->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }

    public function scopeCurrentLocale(Builder $query, ?string $locale = null): Builder
    {
        return $query;
    }
}
