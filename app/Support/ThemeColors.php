<?php

namespace App\Support;

class ThemeColors
{
    public const DEFAULT = 'indigo';

    /** @var array<string, array{primary: string, end: string, hover: string, light: string, ultra: string, glow: string}> */
    public const PALETTE = [
        'indigo'  => ['primary' => '#6366f1', 'end' => '#8b5cf6', 'hover' => '#4f46e5', 'light' => '#a5b4fc', 'ultra' => 'rgba(99,102,241,0.06)',  'glow' => 'rgba(99,102,241,0.18)'],
        'emerald' => ['primary' => '#10b981', 'end' => '#059669', 'hover' => '#047857', 'light' => '#6ee7b7', 'ultra' => 'rgba(16,185,129,0.06)',  'glow' => 'rgba(16,185,129,0.18)'],
        'rose'    => ['primary' => '#f43f5e', 'end' => '#e11d48', 'hover' => '#be123c', 'light' => '#fda4af', 'ultra' => 'rgba(244,63,94,0.06)',   'glow' => 'rgba(244,63,94,0.18)'],
        'amber'   => ['primary' => '#f59e0b', 'end' => '#d97706', 'hover' => '#b45309', 'light' => '#fcd34d', 'ultra' => 'rgba(245,158,11,0.06)',  'glow' => 'rgba(245,158,11,0.18)'],
        'sky'     => ['primary' => '#0ea5e9', 'end' => '#0284c7', 'hover' => '#0369a1', 'light' => '#7dd3fc', 'ultra' => 'rgba(14,165,233,0.06)',  'glow' => 'rgba(14,165,233,0.18)'],
    ];

    /** @return array{primary: string, end: string, hover: string, light: string, ultra: string, glow: string} */
    public static function resolve(?string $name): array
    {
        return self::PALETTE[$name ?? self::DEFAULT] ?? self::PALETTE[self::DEFAULT];
    }

    /** @return array<string, string> */
    public static function swatches(): array
    {
        return array_map(fn (array $colors) => $colors['primary'], self::PALETTE);
    }

    /** @return array<string, string> */
    public static function canvasPrefixes(): array
    {
        return [
            'indigo'  => ['light' => 'rgba(99,102,241,',  'dark' => 'rgba(129,140,248,'],
            'emerald' => ['light' => 'rgba(16,185,129,', 'dark' => 'rgba(52,211,153,'],
            'rose'    => ['light' => 'rgba(244,63,94,',  'dark' => 'rgba(251,113,133,'],
            'amber'   => ['light' => 'rgba(245,158,11,', 'dark' => 'rgba(251,191,36,'],
            'sky'     => ['light' => 'rgba(14,165,233,', 'dark' => 'rgba(56,189,248,'],
        ];
    }

    public static function currentThemeName(): string
    {
        try {
            return app(\App\Settings\AppearanceSettings::class)->theme_color ?: self::DEFAULT;
        } catch (\Throwable) {
            return self::DEFAULT;
        }
    }

    public static function currentPrimaryHex(): string
    {
        return ltrim(self::resolve(self::currentThemeName())['primary'], '#');
    }

    public static function uiAvatarUrl(string $name, int $size = 128, bool $bold = false): string
    {
        $query = http_build_query(array_filter([
            'name'       => $name,
            'background' => self::currentPrimaryHex(),
            'color'      => 'fff',
            'size'       => $size,
            'bold'       => $bold ? 'true' : null,
        ]));

        return 'https://ui-avatars.com/api/?' . $query;
    }
}
