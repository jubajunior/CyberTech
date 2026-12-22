<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_filter_products(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $category = Category::create([
            'name' => 'Laptops',
            'slug' => 'laptops',
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'CyberBook Pro',
            'slug' => 'cyberbook-pro',
            'sku' => 'CBP-001',
            'price' => 1200,
            'stock' => 5,
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Older model',
            'slug' => 'older-model',
            'sku' => 'OLD-001',
            'price' => 800,
            'stock' => 12,
            'is_active' => false,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.products.index', ['search' => 'CyberBook', 'status' => 'active']))
            ->assertOk()
            ->assertSeeText('CyberBook Pro')
            ->assertDontSeeText('Older model');
    }

    public function test_super_admin_can_update_a_product(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $category = Category::create([
            'name' => 'Audio',
            'slug' => 'audio',
            'is_active' => true,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Wireless Headset',
            'slug' => 'wireless-headset',
            'sku' => 'WH-001',
            'price' => 99,
            'stock' => 8,
            'is_active' => true,
        ]);

        $this->actingAs($superAdmin)
            ->put(route('admin.products.update', $product), [
                'category_id' => $category->id,
                'name' => 'Wireless Headset Pro',
                'slug' => 'wireless-headset-pro',
                'sku' => 'WH-002',
                'price' => 129,
                'stock' => 10,
                'is_active' => '1',
                'is_featured' => '1',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Wireless Headset Pro',
            'slug' => 'wireless-headset-pro',
            'sku' => 'WH-002',
            'price' => 129,
            'stock' => 10,
        ]);
    }
}
