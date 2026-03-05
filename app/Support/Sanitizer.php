<?php

namespace App\Support;

class Sanitizer
{
    public static function clean(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map(static fn ($item) => self::clean($item), $value);
        }

        if (! is_string($value)) {
            return $value;
        }

        return trim(strip_tags($value));
    }

    public static function cleanTranslatable(array $value): array
    {
        return [
            'id' => self::clean($value['id'] ?? null),
            'en' => self::clean($value['en'] ?? null),
        ];
    }
}
