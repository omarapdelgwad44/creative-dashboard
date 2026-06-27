<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('appearance.bg_pattern', 'dots');
        $this->migrator->add('appearance.font_family', 'inter');
    }
};
