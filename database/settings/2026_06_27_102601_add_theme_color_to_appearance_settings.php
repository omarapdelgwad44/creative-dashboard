<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('appearance.theme_color', 'indigo');
    }

    public function down(): void
    {
        $this->migrator->delete('appearance.theme_color');
    }
};
