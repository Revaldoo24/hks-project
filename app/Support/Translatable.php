<?php

namespace App\Support;

class Translatable
{
    public static function text(array|string|null $value, ?string $locale = null, string $fallback = 'id'): ?string
    {
        if (is_null($value)) {
            return null;
        }

        if (is_string($value)) {
            return $value;
        }

        $locale = $locale ?? app()->getLocale();

        return $value[$locale]
            ?? $value[$fallback]
            ?? collect($value)->first(fn ($item) => filled($item));
    }

    public static function pair(array|null $value): array
    {
        return [
            'id' => self::normalize($value['id'] ?? null),
            'en' => self::normalize($value['en'] ?? null),
        ];
    }

    private static function normalize(mixed $value): ?string
    {
        if (is_null($value)) {
            return null;
        }

        return trim((string) $value);
    }
}
