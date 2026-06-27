<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class AppearanceSettings extends Settings
{
    public string $bg_pattern;   // none, dots, waves, grid, geometric, particles
    public string $font_family;  // inter, cairo, roboto, poppins, outfit, nunito
    public string $theme_color;  // indigo, emerald, rose, amber, sky

    public static function group(): string
    {
        return 'appearance';
    }
}
