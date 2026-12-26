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
            ->assertSee('name="requires_advance_payment"', false)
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
                'requires_advance_payment' => '1',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Wireless Headset Pro',
            'slug' => 'wireless-headset-pro',
            'sku' => 'WH-002',
            'price' => 129,
            'stock' => 10,
            'requires_advance_payment' => true,
        ]);
    }

    public function test_super_admin_can_create_a_product_requiring_advance_payment(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $category = Category::create([
            'name' => 'Accessories',
            'slug' => 'accessories',
            'is_active' => true,
        ]);

        $this->actingAs($superAdmin)
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'Custom Device',
                'slug' => 'custom-device',
                'price' => 150,
                'stock' => 3,
                'is_active' => '1',
                'requires_advance_payment' => '1',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'slug' => 'custom-device',
            'requires_advance_payment' => true,
        ]);
    }

    public function test_updating_a_product_without_the_advance_payment_checkbox_disables_it(): void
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
            'price' => 99,
            'stock' => 8,
            'is_active' => true,
            'requires_advance_payment' => true,
        ]);

        $this->actingAs($superAdmin)
            ->put(route('admin.products.update', $product), [
                'category_id' => $category->id,
                'name' => 'Wireless Headset',
                'slug' => 'wireless-headset',
                'price' => 99,
                'stock' => 8,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'requires_advance_payment' => false,
        ]);
    }

    public function test_public_flash_messages_render_as_success_toasts(): void
    {
        $this->withSession([
            'status' => 'Product added successfully.',
            'newsletter_status' => 'Thanks! You have been subscribed.',
        ])
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('data-status-toast', false)
            ->assertSee('data-toast-kind="success"', false)
            ->assertSee('role="status"', false)
            ->assertSeeText('Product added successfully.')
            ->assertSeeText('Thanks! You have been subscribed.')
            ->assertSee('data-dismiss-status', false);
    }

    public function test_validation_errors_render_as_error_toasts(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from(route('admin.products.index'))
            ->followingRedirects()
            ->post(route('admin.products.store'), [])
            ->assertOk()
            ->assertSee('data-status-toast', false)
            ->assertSee('data-toast-kind="error"', false)
            ->assertSee('role="alert"', false)
            ->assertSee('data-dismiss-status', false)
            ->assertSeeText('The category id field is required.');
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

    public function test_product_detail_page_renders_zoom_sharing_quantity_and_discount_features(): void
    {
        $category = Category::create([
            'name' => 'Gaming',
            'slug' => 'gaming',
            'is_active' => true,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Stylized VR Headset',
            'slug' => 'stylized-vr-headset',
            'sku' => 'VR-001',
            'short_description' => 'A vivid virtual reality headset.',
            'description' => 'Explore immersive worlds with this headset.',
            'price' => 150,
            'compare_at_price' => 200,
            'stock' => 4,
            'image_url' => 'https://example.com/vr-headset.jpg',
            'is_active' => true,
            'is_featured' => true,
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSeeText('Stylized VR Headset')
            ->assertSeeText('Save 25%')
            ->assertSee('product-showcase', false)
            ->assertSee('data-product-image-open', false)
            ->assertSee('data-product-image-dialog', false)
            ->assertSee('data-product-quantity-control', false)
            ->assertSee('data-product-quantity-step', false)
            ->assertSee('data-product-share', false)
            ->assertSee('data-share-url="'.route('products.show', $product).'"', false)
            ->assertSee('id="reviews"', false);
    }
}
