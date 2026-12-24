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

    public function test_search_suggestions_match_product_name_category_and_description(): void
    {
        $category = Category::create([
            'name' => 'Accessories',
            'slug' => 'accessories',
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Black Wireless Mouse',
            'slug' => 'black-wireless-mouse',
            'sku' => 'WM-001',
            'short_description' => 'Compact black mouse.',
            'price' => 999,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->getJson(route('products.suggestions', ['q' => 'black']))
            ->assertOk()
            ->assertJsonCount(1, 'items')
            ->assertJsonPath('items.0.name', 'Black Wireless Mouse')
            ->assertJsonPath('items.0.category', 'Accessories');
    }

    public function test_public_products_page_renders_mobile_catalog_ui(): void
    {
        $category = Category::create([
            'name' => 'Accessories',
            'slug' => 'accessories',
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Black Wireless Mouse',
            'slug' => 'black-wireless-mouse',
            'sku' => 'WM-001',
            'price' => 999,
            'stock' => 6,
            'is_active' => true,
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('data-mobile-products', false)
            ->assertSeeText('Categories')
            ->assertSeeText('Black Wireless Mouse')
            ->assertSeeText('Limited stock');
    }
}
