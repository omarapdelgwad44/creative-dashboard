<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.brand_name_1', 'Creative');
        $this->migrator->add('general.brand_name_2', 'Dash');
        $this->migrator->add('general.brand_icon', 'bi-lightning-charge-fill');
    }

    public function down(): void
    {
        $this->migrator->delete('general.brand_name_1');
        $this->migrator->delete('general.brand_name_2');
        $this->migrator->delete('general.brand_icon');
    }
};
