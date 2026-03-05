<?php

namespace App\Services;

use App\Support\Translatable;

class SeoService
{
    public function forStaticPage(string $key, string $locale): array
    {
        $meta = config("seo.pages.{$key}", []);

        return [
            'title' => $meta['title'][$locale] ?? $meta['title']['id'] ?? config('app.name'),
            'description' => $meta['description'][$locale] ?? $meta['description']['id'] ?? null,
        ];
    }

    public function forDynamic(
        ?array $metaTitle,
        ?array $metaDescription,
        ?array $fallbackTitle,
        ?array $fallbackDescription,
        string $locale
    ): array {
        return [
            'title' => Translatable::text($metaTitle, $locale) ?? Translatable::text($fallbackTitle, $locale) ?? config('app.name'),
            'description' => Translatable::text($metaDescription, $locale) ?? Translatable::text($fallbackDescription, $locale),
        ];
    }
}
