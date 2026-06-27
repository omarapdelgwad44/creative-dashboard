<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.site_name', 'Creative Dashboard');
        $this->migrator->add('general.site_email', 'admin@creativedash.com');
        $this->migrator->add('general.site_phone', '+966500000000');
        $this->migrator->add('general.site_description', 'A powerful and creative admin dashboard built with Laravel & Livewire.');
        $this->migrator->add('general.maintenance_mode', false);
    }
};
