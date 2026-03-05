<?php

namespace App\Support;

class LocaleSwitcher
{
    /**
     * @return array<string, string>
     */
    public static function alternateUrls(?array $segments = null): array
    {
        return [
            'id' => self::urlFor('id', $segments),
            'en' => self::urlFor('en', $segments),
        ];
    }

    public static function urlFor(string $locale, ?array $segments = null): string
    {
        $segments = $segments ?? request()->segments();

        if ($segments !== [] && in_array($segments[0], ['id', 'en'], true)) {
            $segments[0] = $locale;
        } else {
            array_unshift($segments, $locale);
        }

        return url(implode('/', $segments));
    }
}
