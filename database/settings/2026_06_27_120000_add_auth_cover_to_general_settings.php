<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.auth_cover_image', null);
    }

    public function down(): void
    {
        $this->migrator->delete('general.auth_cover_image');
    }
};
