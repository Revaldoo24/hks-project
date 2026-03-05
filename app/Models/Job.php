<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'location',
        'employment_type',
        'description',
        'requirements',
        'status',
        'published_at',
        'closes_at',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
        'requirements' => 'array',
        'published_at' => 'datetime',
        'closes_at' => 'datetime',
        'meta_title' => 'array',
        'meta_description' => 'array',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'open')
            ->where(function (Builder $subQuery): void {
                $subQuery->whereNull('published_at')->orWhere('published_at', '<=', now());
            })
            ->where(function (Builder $subQuery): void {
                $subQuery->whereNull('closes_at')->orWhere('closes_at', '>=', now());
            });
    }

    public function scopeCurrentLocale(Builder $query, ?string $locale = null): Builder
    {
        return $query;
    }
}
