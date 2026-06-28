<?php

namespace Database\Seeders;

use App\Settings\GeneralSettings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class AuthCoverSeeder extends Seeder
{
    public function run(): void
    {
        $url = 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1500&q=80';

        try {
            $contents = file_get_contents($url, false, stream_context_create([
                'http' => ['timeout' => 15, 'user_agent' => 'CreativeDashboardSeeder/1.0'],
            ]));

            if ($contents === false) {
                $this->command->warn('⚠ Could not download auth cover image.');

                return;
            }

            $path = 'settings/auth-cover.jpg';
            Storage::disk('public')->put($path, $contents);

            $settings = app(GeneralSettings::class);
            if ($settings->auth_cover_image && $settings->auth_cover_image !== $path) {
                Storage::disk('public')->delete($settings->auth_cover_image);
            }
            $settings->auth_cover_image = $path;
            $settings->save();

            $this->command->info('✅ Login cover image seeded successfully!');
        } catch (\Throwable $e) {
            $this->command->warn('⚠ Auth cover seed skipped: ' . $e->getMessage());
        }
    }
}
