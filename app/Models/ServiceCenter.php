<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class ServiceCenter extends Model
{
    use HasFactory;

    protected $fillable = [
        'subholding_id',
        'center_type',
        'name',
        'city',
        'address',
        'phone',
        'maps_url',
        'operating_hours',
        'is_test_ride_available',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_test_ride_available' => 'boolean',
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
}
