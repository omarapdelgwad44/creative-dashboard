<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $site_name;
    public string $site_email;
    public string $site_phone;
    public string $site_description;
    public bool $maintenance_mode;
    public ?string $site_logo;
    public ?string $site_favicon;
    public ?string $auth_cover_image;
    public string $brand_name_1;
    public string $brand_name_2;
    public string $brand_icon;

    public static function group(): string
    {
        return 'general';
    }
}
