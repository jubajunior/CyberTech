<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StoreProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Digital Services' => 'Digital design, social media, and advertising services.',
            'Laptops' => 'Performance laptops and ultrabooks.',
            'Smartphones' => 'Modern smartphones and accessories.',
            'Gaming' => 'Gaming consoles, mice, keyboards and setups.',
            'Audio' => 'Headphones, speakers and audio gear.',
            'Accessories' => 'Essential tech accessories.',
            'Mouse' => 'Gaming and productivity mice.',
            'Keyboard' => 'Mechanical and wireless keyboards.',
        ];

        $categoryModels = collect();
        foreach (array_values($categories) as $index => $description) {
            $name = array_keys($categories)[$index];
            $categoryModels->push(Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                    'is_active' => true,
                    'sort_order' => $index,
                ],
            ));
        }

        Category::where('slug', 'smart-home')->update([
            'is_active' => false,
            'updated_at' => now(),
        ]);

        $products = [
            ['CyberBook Pro 14', 'Laptops', 'CBP14-001', 118000, 132000, 18, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=800&q=85', true],
            ['Nova Pixel 5G', 'Smartphones', 'NP5G-002', 68500, null, 24, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=800&q=85', true],
            ['Pulse Wireless ANC', 'Audio', 'PWA-003', 12900, 15500, 32, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=85', true],
            ['Vector Gaming Mouse', 'Mouse', 'VGM-004', 4850, null, 45, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?auto=format&fit=crop&w=800&q=85', false],
            ['PlayStation 5', 'Gaming', 'PS5-005', 75000, null, 8, 'https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?auto=format&fit=crop&w=800&q=85', true],
            ['Smart Watch Air', 'Accessories', 'SWA-006', 18900, 21000, 20, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=85', true],
            ['Keychron Mechanical Keyboard', 'Keyboard', 'KMK-007', 14200, null, 14, 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=800&q=85', false],
            ['Portable Bluetooth Speaker', 'Audio', 'PBS-008', 6200, 7500, 28, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=800&q=85', false],
        ];

        foreach ($products as [$name, $categoryName, $sku, $price, $compareAtPrice, $stock, $image, $featured]) {
            $category = $categoryModels->first(fn (Category $item) => $item->name === $categoryName);

            Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $category->id,
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'short_description' => "{$name} from the CyberTech collection.",
                    'description' => "A quality {$name} selected for reliable everyday use.",
                    'price' => $price,
                    'compare_at_price' => $compareAtPrice,
                    'stock' => $stock,
                    'image_url' => $image,
                    'is_active' => true,
                    'is_featured' => $featured,
                ],
            );
        }
    }
}
