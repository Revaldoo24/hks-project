<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Cta extends Model
{
    use HasFactory;

    protected $fillable = [
        'subholding_id',
        'campaign_name',
        'page_key',
        'title',
        'button_text',
        'destination_url',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'title' => 'array',
        'button_text' => 'array',
        'is_active' => 'boolean',
    ];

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
}
