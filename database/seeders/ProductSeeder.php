<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Curated Unsplash images matched to each product category (no random picsum).
     *
     * @var array<int, array{brand: string, name: array{ar: string, en: string}, description: array{ar: string, en: string}, price: float, image: string}>
     */
    private array $products = [
        [
            'brand' => 'Veltro',
            'name' => ['ar' => 'حذاء Veltro Air للجري', 'en' => 'Veltro Air Running Shoes'],
            'description' => [
                'ar' => 'حذاء رياضي خفيف للجري اليومي مع دعم مريح للقدمين.',
                'en' => 'Lightweight running shoes for daily training with cushioned foot support.',
            ],
            'price' => 129.99,
            'image' => 'https://images.pexels.com/photos/1464625/pexels-photo-1464625.jpeg?auto=compress&cs=tinysrgb&w=800',
        ],
        [
            'brand' => 'Strydex',
            'name' => ['ar' => 'حقيبة Strydex Pro الرياضية', 'en' => 'Strydex Pro Sports Bag'],
            'description' => [
                'ar' => 'حقيبة رياضية واسعة مع جيوب متعددة للتمرين والسفر.',
                'en' => 'Spacious sports bag with multiple compartments for gym and travel.',
            ],
            'price' => 59.99,
            'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&q=80',
        ],
        [
            'brand' => 'Novix',
            'name' => ['ar' => 'سماعات Novix Wave اللاسلكية', 'en' => 'Novix Wave Wireless Earbuds'],
            'description' => [
                'ar' => 'سماعات أذن لاسلكية بجودة صوت عالية وعزل للضوضاء.',
                'en' => 'Wireless earbuds with clear audio and active noise isolation.',
            ],
            'price' => 249.00,
            'image' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=800&q=80',
        ],
        [
            'brand' => 'Lumera',
            'name' => ['ar' => 'هاتف Lumera Pulse الذكي', 'en' => 'Lumera Pulse Smartphone'],
            'description' => [
                'ar' => 'هاتف ذكي بشاشة حادة وكاميرا متقدمة للاستخدام اليومي.',
                'en' => 'Smartphone with a sharp display and advanced camera for everyday use.',
            ],
            'price' => 899.00,
            'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800&q=80',
        ],
        [
            'brand' => 'Novix',
            'name' => ['ar' => 'سماعات Novix Studio فوق الأذن', 'en' => 'Novix Studio Over-Ear Headphones'],
            'description' => [
                'ar' => 'سماعات over-ear بصوت غني وراحة طويلة للاستماع.',
                'en' => 'Over-ear headphones with rich sound and long-wear comfort.',
            ],
            'price' => 349.50,
            'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&q=80',
        ],
        [
            'brand' => 'Veltro',
            'name' => ['ar' => 'تيشيرت Veltro Dri-FIT الرياضي', 'en' => 'Veltro Dri-FIT Performance Tee'],
            'description' => [
                'ar' => 'تيشيرت رياضي يمتص العرق ويبقيك منتعشاً أثناء التمرين.',
                'en' => 'Moisture-wicking athletic tee that keeps you cool during workouts.',
            ],
            'price' => 34.99,
            'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800&q=80',
        ],
        [
            'brand' => 'Lumera',
            'name' => ['ar' => 'ساعة Lumera Fit الذكية', 'en' => 'Lumera Fit Smartwatch'],
            'description' => [
                'ar' => 'ساعة ذكية لتتبع اللياقة والنبض والإشعارات اليومية.',
                'en' => 'Smartwatch for fitness tracking, heart rate, and daily notifications.',
            ],
            'price' => 399.00,
            'image' => 'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=800&q=80',
        ],
        [
            'brand' => 'Lumera',
            'name' => ['ar' => 'تابلت Lumera Tab Pro', 'en' => 'Lumera Tab Pro Tablet'],
            'description' => [
                'ar' => 'تابلت نحيف للعمل والترفيه مع شاشة كبيرة ووضوح عالي.',
                'en' => 'Slim tablet for work and entertainment with a large, vivid display.',
            ],
            'price' => 499.00,
            'image' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=800&q=80',
        ],
    ];

    public function run(): void
    {
        Product::query()->each(fn (Product $product) => $product->clearMediaCollection('images'));

        foreach ($this->products as $index => $item) {
            $brand = Brand::where('name->en', $item['brand'])->first();

            $product = Product::updateOrCreate(
                ['name->en' => $item['name']['en']],
                [
                    'name'        => $item['name'],
                    'description' => $item['description'],
                    'price'       => $item['price'],
                    'brand_id'    => $brand?->id,
                    'is_active'   => true,
                    'sort_order'  => $index + 1,
                ]
            );

            $product->clearMediaCollection('images');

            try {
                $this->attachProductImage($product, $item['image']);
            } catch (\Throwable $e) {
                $this->command->warn("⚠ Could not download image for: {$item['name']['en']} ({$e->getMessage()})");
            }
        }

        $validBrands = ['Veltro', 'Strydex', 'Novix', 'Lumera', 'Apexon'];
        Brand::whereNotIn('name->en', $validBrands)->get()->each->delete();

        $validProducts = collect($this->products)->pluck('name.en');
        Product::whereNotIn('name->en', $validProducts)->get()->each->delete();

        $this->command->info('✅ Products seeded successfully!');
    }

    private function attachProductImage(Product $product, string $url): void
    {
        try {
            $media = $product->addMediaFromUrl($url)->toMediaCollection('images');
        } catch (\Throwable) {
            $contents = file_get_contents($url, false, stream_context_create([
                'http' => ['timeout' => 20, 'user_agent' => 'CreativeDashboardSeeder/1.0'],
            ]));

            if ($contents === false) {
                throw new \RuntimeException('Download failed');
            }

            $extension = str_contains($url, '.png') ? 'png' : 'jpg';
            $media = $product->addMediaFromString($contents)
                ->usingFileName('product-' . $product->id . '.' . $extension)
                ->toMediaCollection('images');
        }

        $media->setCustomProperty('is_primary', true);
        $media->save();
    }
}
