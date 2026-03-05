<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'subholding_id',
        'slug',
        'category',
        'name',
        'summary',
        'description',
        'price_label',
        'warranty_info',
        'feature_highlights',
        'technical_specs',
        'gallery_images',
        'is_featured',
        'image_path',
        'cta_url',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'name' => 'array',
        'summary' => 'array',
        'description' => 'array',
        'feature_highlights' => 'array',
        'technical_specs' => 'array',
        'gallery_images' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function subholding(): BelongsTo
    {
        return $this->belongsTo(Subholding::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeCurrentLocale(Builder $query, ?string $locale = null): Builder
    {
        return $query;
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }
}
