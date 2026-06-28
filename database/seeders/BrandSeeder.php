<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            [
                'name' => ['ar' => 'فيلترو', 'en' => 'Veltro'],
                'website' => 'https://veltro.example.com',
                'sort_order' => 1,
            ],
            [
                'name' => ['ar' => 'سترايدكس', 'en' => 'Strydex'],
                'website' => 'https://strydex.example.com',
                'sort_order' => 2,
            ],
            [
                'name' => ['ar' => 'نوفيكس', 'en' => 'Novix'],
                'website' => 'https://novix.example.com',
                'sort_order' => 3,
            ],
            [
                'name' => ['ar' => 'لوميرا', 'en' => 'Lumera'],
                'website' => 'https://lumera.example.com',
                'sort_order' => 4,
            ],
            [
                'name' => ['ar' => 'أبكسون', 'en' => 'Apexon'],
                'website' => 'https://apexon.example.com',
                'sort_order' => 5,
            ],
        ];

        foreach ($brands as $brand) {
            Brand::updateOrCreate(
                ['name->en' => $brand['name']['en']],
                [
                    'name'       => $brand['name'],
                    'website'    => $brand['website'],
                    'is_active'  => true,
                    'sort_order' => $brand['sort_order'],
                ]
            );
        }

        $this->command->info('✅ Brands seeded successfully!');
    }
}
