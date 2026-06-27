<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class BrandFavicon
{
    public static function resolve(?string $siteFavicon, string $brandIcon, ?string $themeColor = null): string
    {
        if ($siteFavicon) {
            return Storage::url($siteFavicon);
        }

        return self::dataUri($brandIcon, $themeColor);
    }

    public static function dataUri(string $brandIcon, ?string $themeColor = null): string
    {
        $primary = ThemeColors::resolve($themeColor)['primary'];
        $slug    = preg_replace('/^bi-/', '', $brandIcon) ?: 'lightning-charge-fill';
        $inner   = self::iconInnerSvg($slug);

        if ($inner === '') {
            return self::encodeSvg(
                '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32">'
                . '<rect width="32" height="32" rx="7" fill="' . e($primary) . '"/>'
                . '<path fill="#ffffff" d="M9.5 2 8 8H3l5.5 8.5L9 11h5L9.5 2z"/>'
                . '</svg>'
            );
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32">'
            . '<rect width="32" height="32" rx="7" fill="' . e($primary) . '"/>'
            . '<svg x="6" y="6" width="20" height="20" viewBox="0 0 16 16" fill="#ffffff">'
            . $inner
            . '</svg>'
            . '</svg>';

        return self::encodeSvg($svg);
    }

    private static function iconInnerSvg(string $slug): string
    {
        $svg = Cache::remember("brand-icon-svg:{$slug}", 86400, function () use ($slug) {
            $url = "https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/icons/{$slug}.svg";
            $ctx = stream_context_create(['http' => ['timeout' => 3]]);

            return @file_get_contents($url, false, $ctx) ?: '';
        });

        if ($svg === '') {
            return '';
        }

        $inner = preg_replace('/^.*?<svg[^>]*>/is', '', $svg);
        $inner = preg_replace('/<\/svg>.*/is', '', $inner);

        return preg_replace('/fill="currentColor"/', 'fill="#ffffff"', $inner) ?? $inner;
    }

    private static function encodeSvg(string $svg): string
    {
        return 'data:image/svg+xml,' . rawurlencode($svg);
    }
}
