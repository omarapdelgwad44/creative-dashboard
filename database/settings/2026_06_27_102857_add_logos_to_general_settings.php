<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.site_logo', null);
        $this->migrator->add('general.site_favicon', null);
    }

    public function down(): void
    {
        $this->migrator->delete('general.site_logo');
        $this->migrator->delete('general.site_favicon');
    }
};
