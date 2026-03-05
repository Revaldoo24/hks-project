<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'subholding_id',
        'slug',
        'title',
        'excerpt',
        'content',
        'thumbnail_path',
        'status',
        'published_at',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'title' => 'array',
        'excerpt' => 'array',
        'content' => 'array',
        'published_at' => 'datetime',
        'meta_title' => 'array',
        'meta_description' => 'array',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function subholding(): BelongsTo
    {
        return $this->belongsTo(Subholding::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->where(function (Builder $subQuery): void {
                $subQuery->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function scopeCurrentLocale(Builder $query, ?string $locale = null): Builder
    {
        return $query;
    }
}
