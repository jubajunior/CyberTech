<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class GuestCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_buy_a_product_now_without_an_account(): void
    {
        $product = $this->createProduct();

        $this->post(route('checkout.buy-now', $product), [
            'quantity' => 2,
        ])
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHas('cart', [$product->id => 2]);

        $this->assertGuest();

        $this->get(route('checkout.create'))
            ->assertOk()
            ->assertSeeText('Guest checkout')
            ->assertSeeText('No account required. Enter your delivery details below.')
            ->assertSeeText('Bangla QR')
            ->assertSeeText('Bank')
            ->assertSeeText('bKash')
            ->assertSeeText('Nagad')
            ->assertSee('data-location-options', false)
            ->assertSee('data-coupon-form', false)
            ->assertSee('data-coupon-code', false)
            ->assertSee('data-coupon-apply', false)
            ->assertSee('name="division"', false)
            ->assertSee('name="district"', false)
            ->assertDontSee('name="area_type"', false)
            ->assertDontSee('name="customer_email"', false)
            ->assertSee('name="area_name" data-location-area-name', false)
            ->assertSee('name="house_street"', false)
            ->assertSee('data-checkout-status', false)
            ->assertSee('data-address-preview', false)
            ->assertSee('data-place-order', false);
    }

    public function test_coupon_apply_returns_json_without_reloading_checkout(): void
    {
        $product = $this->createProduct();
        Coupon::create([
            'code' => 'SAVE10',
            'name' => 'Ten percent off',
            'type' => 'percentage',
            'value' => 10,
            'minimum_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->withSession(['cart' => [$product->id => 1]])
            ->postJson(route('coupon.apply'), [
                'code' => 'SAVE10',
            ])
            ->assertOk()
            ->assertJson([
                'code' => 'SAVE10',
                'discount' => 120,
                'subtotal' => 1200,
                'total' => 1180,
            ]);

        $response->assertSessionHas('coupon_code', 'SAVE10');
    }

    public function test_guest_can_add_a_product_to_cart_without_an_account(): void
    {
        $product = $this->createProduct();

        $this->from(route('products.show', $product))
            ->post(route('cart.store', $product), [
                'quantity' => 1,
            ])
            ->assertRedirect(route('products.show', $product))
            ->assertSessionHas('cart', [$product->id => 1]);

        $this->assertGuest();
    }

    public function test_guest_can_place_an_order_with_contact_and_delivery_information(): void
    {
        $product = $this->createProduct();

        $this->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Savar',
                'house_street' => 'House 10, Road 4',
                'payment_method' => 'cod',
            ])
            ->assertRedirect()
            ->assertSessionMissing('cart')
            ->assertSessionHas('checkout_order_id');

        $order = Order::query()->firstOrFail();

        $this->assertNull($order->user_id);
        $this->assertSame('Rafi Hasan', $order->customer_name);
        $this->assertNull($order->customer_email);
        $this->assertSame('Dhaka', $order->division);
        $this->assertSame('Dhaka', $order->district);
        $this->assertSame('Savar', $order->area_name);
        $this->assertSame('House 10, Road 4', $order->house_street);
        $this->assertSame('House 10, Road 4, Savar, Dhaka, Dhaka', $order->shipping_address);
        $this->assertSame(4, $product->fresh()->stock);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->get(route('checkout.success', $order))
            ->assertOk()
            ->assertSeeText('Order confirmed')
            ->assertSeeText('Rafi Hasan');
    }

    #[DataProvider('dhakaCityAreas')]
    public function test_guest_checkout_accepts_dhaka_city_area(string $area): void
    {
        $product = $this->createProduct();

        $this->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => $area,
                'house_street' => 'House 10, Road 4',
                'payment_method' => 'cod',
            ])
            ->assertRedirect()
            ->assertSessionHas('checkout_order_id');

        $this->assertDatabaseHas('orders', [
            'division' => 'Dhaka',
            'district' => 'Dhaka',
            'area_name' => $area,
        ]);
    }

    public static function dhakaCityAreas(): array
    {
        return [
            'Paltan' => ['Paltan'],
            'Uttara' => ['Uttara'],
        ];
    }

    public function test_guest_checkout_requires_complete_delivery_details(): void
    {
        $product = $this->createProduct();

        $this->from(route('checkout.create'))
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'payment_method' => 'cod',
            ])
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors([
                'division',
                'district',
                'area_name',
                'house_street',
            ]);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_guest_checkout_rejects_an_upazila_outside_the_selected_district(): void
    {
        $product = $this->createProduct();

        $this->from(route('checkout.create'))
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Unknown Upazila',
                'house_street' => 'House 10, Road 4',
                'payment_method' => 'cod',
            ])
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors('area_name');

        $this->assertDatabaseCount('orders', 0);
    }

    #[DataProvider('paymentMethods')]
    public function test_guest_checkout_accepts_supported_payment_methods(string $paymentMethod): void
    {
        $product = $this->createProduct();

        $this->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Paltan',
                'house_street' => 'House 10, Road 4',
                'payment_method' => $paymentMethod,
            ])
            ->assertRedirect()
            ->assertSessionHas('checkout_order_id');

        $this->assertDatabaseHas('orders', [
            'payment_method' => $paymentMethod,
        ]);

        $order = Order::query()->firstOrFail();
        $this->assertSame($paymentMethod, $order->payment_method);
    }

    public static function paymentMethods(): array
    {
        return [
            'cash on delivery' => ['cod'],
            'Bangla QR' => ['bangla_qr'],
            'bank' => ['bank'],
            'bKash' => ['bkash'],
            'Nagad' => ['nagad'],
        ];
    }

    public function test_guest_checkout_rejects_an_unsupported_payment_method(): void
    {
        $product = $this->createProduct();

        $this->from(route('checkout.create'))
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Paltan',
                'house_street' => 'House 10, Road 4',
                'payment_method' => 'crypto',
            ])
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors('payment_method');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_super_admin_cannot_use_guest_checkout(): void
    {
        $product = $this->createProduct();
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->post(route('checkout.buy-now', $product), [
                'quantity' => 1,
            ])
            ->assertForbidden();
    }

    private function createProduct(): Product
    {
        $category = Category::create([
            'name' => 'Laptops',
            'slug' => 'laptops',
            'is_active' => true,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'CyberBook Pro',
            'slug' => 'cyberbook-pro',
            'sku' => 'CBP-001',
            'price' => 1200,
            'stock' => 6,
            'is_active' => true,
        ]);
    }
}
