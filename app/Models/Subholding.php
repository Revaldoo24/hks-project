<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Subholding extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'tagline',
        'profile',
        'banner_path',
        'promo_title',
        'promo_description',
        'shopee_url',
        'tiktok_url',
        'instagram_url',
        'whatsapp_url',
        'support_email',
        'support_phone',
        'office_address',
        'meta_title',
        'meta_description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'name' => 'array',
        'tagline' => 'array',
        'profile' => 'array',
        'promo_title' => 'array',
        'promo_description' => 'array',
        'meta_title' => 'array',
        'meta_description' => 'array',
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class)->orderBy('sort_order');
    }

    public function banners(): HasMany
    {
        return $this->hasMany(Banner::class)->orderBy('sort_order');
    }

    public function ctas(): HasMany
    {
        return $this->hasMany(Cta::class)->orderBy('sort_order');
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class)->latest('published_at');
    }

    public function serviceCenters(): HasMany
    {
        return $this->hasMany(ServiceCenter::class)->orderBy('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class)->orderBy('sort_order');
    }

    public function productRegistrations(): HasMany
    {
        return $this->hasMany(ProductRegistration::class)->latest();
    }

    public function dealerInquiries(): HasMany
    {
        return $this->hasMany(DealerInquiry::class)->latest();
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
