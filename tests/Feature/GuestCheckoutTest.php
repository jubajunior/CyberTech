<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class GuestCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_buy_a_product_now_without_an_account(): void
    {
        $product = $this->createProduct();
        $banglaQr = PaymentMethod::query()->where('code', 'bangla_qr')->firstOrFail();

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
            ->assertSee('value="bangla_qr" data-payment-label="Bangla QR / Bank" data-payment-requires-proof="true"', false)
            ->assertSeeText('Bangla QR / Bank')
            ->assertDontSee('value="bank" data-payment-label="Bank"', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('data-payment-details-method="bkash"', false)
            ->assertSee('data-payment-details-method="nagad"', false)
            ->assertSee('data-copy-payment-number="01575130424"', false)
            ->assertSeeText('Copy number')
            ->assertSee(route('payment-methods.qr-image', $banglaQr), false)
            ->assertSee('data-payment-proof', false)
            ->assertSeeText('bKash')
            ->assertSeeText('Nagad')
            ->assertSeeText('Select to view details')
            ->assertSee('aria-controls="payment-details-panel"', false)
            ->assertSee('id="payment-details-panel"', false)
            ->assertSeeText('Payment details')
            ->assertSee('data-mobile-store-navigation', false)
            ->assertSee('data-mobile-nav', false)
            ->assertSeeText('Checkout progress')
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
            ->assertSee('role="progressbar"', false)
            ->assertSee('data-checkout-progress-bar', false)
            ->assertSee('data-checkout-step-node="1"', false)
            ->assertSee('data-checkout-summary-item', false)
            ->assertSee('data-selected-payment', false)
            ->assertSee('data-place-order-pending', false)
            ->assertSee('data-address-preview', false)
            ->assertSee('data-place-order', false);
    }

    public function test_checkout_retains_selected_payment_method_after_validation_errors(): void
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
                'payment_method' => 'bkash',
            ])
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors('house_street');

        $this->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('value="bkash" data-payment-label="bKash" data-payment-requires-proof="true" aria-controls="payment-details-panel" checked', false);
    }

    public function test_checkout_renders_active_payment_methods_from_the_database(): void
    {
        $product = $this->createProduct();
        $method = PaymentMethod::factory()->create([
            'code' => 'manual_transfer',
            'name' => ['en' => 'Manual transfer', 'bn' => 'ম্যানুয়াল ট্রান্সফার', 'ar' => 'تحويل يدوي'],
            'description' => ['en' => 'Transfer using these details.', 'bn' => 'এই তথ্য ব্যবহার করে ট্রান্সফার করুন।', 'ar' => 'حوّل باستخدام هذه البيانات.'],
            'payment_number' => '123456789',
            'requires_proof' => false,
        ]);
        PaymentMethod::query()->where('code', 'nagad')->update(['is_active' => false]);

        $this->withSession(['cart' => [$product->id => 1]])
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('value="manual_transfer" data-payment-label="Manual transfer" data-payment-requires-proof="false"', false)
            ->assertSee('data-payment-details-method="manual_transfer"', false)
            ->assertSee('data-copy-payment-number="123456789"', false)
            ->assertDontSee('value="nagad" data-payment-label="Nagad"', false);
    }

    public function test_checkout_hides_cash_on_delivery_when_cart_contains_an_advance_payment_product(): void
    {
        $regularProduct = $this->createProduct();
        $advancePaymentProduct = $this->createProduct(['requires_advance_payment' => true]);

        $this->withSession(['cart' => [
            $regularProduct->id => 1,
            $advancePaymentProduct->id => 1,
        ]])
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertDontSee('value="cod" data-payment-label="Cash on delivery"', false)
            ->assertSee('value="bkash" data-payment-label="bKash"', false)
            ->assertSeeText('Cash on delivery is unavailable because your cart contains an item that requires advance payment.');
    }

    public function test_checkout_disables_submission_when_no_eligible_payment_method_is_active(): void
    {
        $advancePaymentProduct = $this->createProduct(['requires_advance_payment' => true]);
        PaymentMethod::query()->where('code', '!=', 'cod')->update(['is_active' => false]);

        $this->withSession(['cart' => [$advancePaymentProduct->id => 1]])
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertDontSee('value="cod" data-payment-label="Cash on delivery"', false)
            ->assertSeeText('No payment methods are currently available for this cart. Please contact support before placing your order.')
            ->assertSee('data-place-order disabled', false);
    }

    public function test_checkout_rejects_cash_on_delivery_for_a_mixed_cart_with_an_advance_payment_product(): void
    {
        $regularProduct = $this->createProduct();
        $advancePaymentProduct = $this->createProduct(['requires_advance_payment' => true]);

        $this->from(route('checkout.create'))
            ->withSession(['cart' => [
                $regularProduct->id => 1,
                $advancePaymentProduct->id => 1,
            ]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Paltan',
                'house_street' => 'House 10, Road 4',
                'payment_method' => 'cod',
            ])
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors('payment_method');

        $this->assertSame(
            'Cash on delivery is unavailable because your cart contains an item that requires advance payment.',
            session('errors')->getBag('default')->first('payment_method'),
        );
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_requires_proof_when_the_database_method_requires_it(): void
    {
        $product = $this->createProduct();
        $cashOnDelivery = PaymentMethod::query()->where('code', 'cod')->firstOrFail();
        $cashOnDelivery->update(['requires_proof' => true]);

        $this->from(route('checkout.create'))
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Paltan',
                'house_street' => 'House 10, Road 4',
                'payment_method' => 'cod',
            ])
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors('payment_proof');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_guest_checkout_rejects_an_inactive_database_payment_method(): void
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
                'payment_method' => 'bank',
            ])
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors('payment_method');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_guest_checkout_requires_payment_proof_for_bangla_qr(): void
    {
        $product = $this->createProduct();

        $response = $this->from(route('checkout.create'))
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Paltan',
                'house_street' => 'House 10, Road 4',
                'payment_method' => 'bangla_qr',
            ]);

        $response->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors('payment_proof');
        $this->assertSame(
            'The payment screenshot field is required.',
            session('errors')->getBag('default')->first('payment_proof'),
        );

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_guest_checkout_rejects_non_image_payment_proof(): void
    {
        $product = $this->createProduct();

        $response = $this->from(route('checkout.create'))
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Paltan',
                'house_street' => 'House 10, Road 4',
                'payment_method' => 'bangla_qr',
                'payment_proof' => UploadedFile::fake()->create('payment-proof.txt', 10, 'text/plain'),
            ]);

        $response->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors('payment_proof');
        $this->assertSame(
            'The payment screenshot must be an image.',
            session('errors')->getBag('default')->first('payment_proof'),
        );

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_guest_checkout_rejects_an_unsupported_payment_proof_image_format(): void
    {
        $product = $this->createProduct();
        $gifProof = UploadedFile::fake()->createWithContent(
            'payment-proof.gif',
            base64_decode('R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs='),
        );

        $response = $this->from(route('checkout.create'))
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Paltan',
                'house_street' => 'House 10, Road 4',
                'payment_method' => 'bangla_qr',
                'payment_proof' => $gifProof,
            ]);

        $response->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors('payment_proof');
        $this->assertSame(
            'The payment screenshot must be a file of type: jpg, jpeg, png, webp.',
            session('errors')->getBag('default')->first('payment_proof'),
        );

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_guest_checkout_rejects_payment_proof_larger_than_five_megabytes(): void
    {
        $product = $this->createProduct();
        $oversizedProof = $this->fakePaymentProof('oversized-payment-proof.png', 5 * 1024 * 1024);

        $response = $this->from(route('checkout.create'))
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Paltan',
                'house_street' => 'House 10, Road 4',
                'payment_method' => 'bangla_qr',
                'payment_proof' => $oversizedProof,
            ]);

        $response->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors('payment_proof');
        $this->assertSame(
            'The payment screenshot must not be greater than 5120 kilobytes.',
            session('errors')->getBag('default')->first('payment_proof'),
        );

        $this->assertDatabaseCount('orders', 0);
    }

    #[DataProvider('mobileWalletPaymentMethods')]
    public function test_guest_checkout_requires_payment_proof_for_mobile_wallets(string $paymentMethod): void
    {
        $product = $this->createProduct();

        $response = $this->from(route('checkout.create'))
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Paltan',
                'house_street' => 'House 10, Road 4',
                'payment_method' => $paymentMethod,
            ]);

        $response->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors('payment_proof');
        $this->assertSame(
            'The payment screenshot field is required.',
            session('errors')->getBag('default')->first('payment_proof'),
        );
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_authenticated_customer_checkout_is_prefilled_from_saved_profile_address(): void
    {
        $product = $this->createProduct();
        $customer = User::factory()->create([
            'phone' => '01700000000',
            'division' => 'Dhaka',
            'district' => 'Dhaka',
            'area_name' => 'Savar',
            'house_street' => 'House 10, Road 4',
        ]);

        $this->actingAs($customer)
            ->withSession(['cart' => [$product->id => 1]])
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('name="customer_phone" value="01700000000"', false)
            ->assertSee('value="Dhaka" selected', false)
            ->assertSee('value="Savar" selected', false)
            ->assertSee('House 10, Road 4', false);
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
            ->assertSeeText('Rafi Hasan')
            ->assertSeeText('Order details')
            ->assertSeeText('CyberBook Pro')
            ->assertSeeText('2 items')
            ->assertSeeText('House 10, Road 4, Savar, Dhaka, Dhaka')
            ->assertSeeText('Order status: Pending')
            ->assertSeeText('৳2,500.00')
            ->assertSee('data-mobile-store-navigation', false)
            ->assertSee('data-mobile-nav', false)
            ->assertSee('data-print-brand', false)
            ->assertSee('img/cybertech-01.png', false)
            ->assertSee('data-order-download', false)
            ->assertSeeText('Download image')
            ->assertSee('data-order-copy', false)
            ->assertSee('data-order-print', false)
            ->assertSee('data-order-number="'.$order->number.'"', false);
    }

    public function test_authenticated_customer_can_open_their_order_tracking_page_from_confirmation(): void
    {
        $product = $this->createProduct();
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => $customer->name,
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Paltan',
                'house_street' => 'House 10, Road 4',
                'payment_method' => 'cod',
            ])
            ->assertRedirect();

        $order = Order::query()->firstOrFail();

        $this->get(route('checkout.success', $order))
            ->assertOk()
            ->assertSee('href="'.route('orders.track', $order).'"', false)
            ->assertSeeText('Track order');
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
        $this->assertNull($order->payment_proof_path);
    }

    public static function paymentMethods(): array
    {
        return [
            'cash on delivery' => ['cod'],
        ];
    }

    #[DataProvider('mobileWalletPaymentMethods')]
    public function test_guest_can_place_mobile_wallet_order_with_private_payment_proof(string $paymentMethod): void
    {
        Storage::fake('local');
        $product = $this->createProduct();
        $paymentProof = $this->fakePaymentProof();
        $paymentProofData = $paymentProof->get();

        $response = $this->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Paltan',
                'house_street' => 'House 10, Road 4',
                'payment_method' => $paymentMethod,
                'payment_proof' => $paymentProof,
            ]);

        $order = Order::query()->firstOrFail();
        $response->assertRedirect(route('checkout.success', $order))
            ->assertSessionHas('checkout_order_id', $order->id);
        $this->assertSame($paymentMethod, $order->payment_method);
        $this->assertNull($order->payment_proof_path);
        $this->assertSame($paymentProofData, $order->paymentProof->file_data);
        $this->assertDatabaseHas('order_payment_proofs', [
            'order_id' => $order->id,
            'mime_type' => 'image/png',
        ]);
        $this->assertSame([], Storage::disk('local')->allFiles('payment-proofs'));
        $this->get(route('checkout.success', $order))
            ->assertOk()
            ->assertSeeText('Payment screenshot received. It will be verified before your order is processed.');
    }

    public static function mobileWalletPaymentMethods(): array
    {
        return [
            'bKash' => ['bkash'],
            'Nagad' => ['nagad'],
        ];
    }

    public function test_guest_can_place_bangla_qr_order_with_private_payment_proof(): void
    {
        $product = $this->createProduct();
        $paymentProof = $this->fakePaymentProof();
        $paymentProofData = $paymentProof->get();

        $response = $this->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Paltan',
                'house_street' => 'House 10, Road 4',
                'payment_method' => 'bangla_qr',
                'payment_proof' => $paymentProof,
            ]);

        $order = Order::query()->firstOrFail();
        $response->assertRedirect(route('checkout.success', $order))
            ->assertSessionHas('checkout_order_id', $order->id);
        $this->assertSame('bangla_qr', $order->payment_method);
        $this->assertNull($order->payment_proof_path);
        $this->assertSame($paymentProofData, $order->paymentProof->file_data);
        $this->assertDatabaseHas('order_payment_proofs', [
            'order_id' => $order->id,
            'mime_type' => 'image/png',
        ]);

        $this->get(route('checkout.success', $order))
            ->assertOk()
            ->assertSeeText('Payment: Bangla QR / Bank · Pending')
            ->assertSeeText('Payment screenshot received. It will be verified before your order is processed.');
    }

    private function fakePaymentProof(string $filename = 'payment-proof.png', int $paddingBytes = 0): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $filename,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jXioAAAAASUVORK5CYII=').str_repeat('x', $paddingBytes),
        );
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
                'payment_method' => 'bank',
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

    private function createProduct(array $attributes = []): Product
    {
        $categoryNumber = Category::query()->count();
        $productNumber = Product::query()->count();
        $category = Category::create([
            'name' => $categoryNumber === 0 ? 'Laptops' : 'Laptops '.$categoryNumber,
            'slug' => $categoryNumber === 0 ? 'laptops' : 'laptops-'.$categoryNumber,
            'is_active' => true,
        ]);

        return Product::create(array_replace([
            'category_id' => $category->id,
            'name' => $productNumber === 0 ? 'CyberBook Pro' : 'CyberBook Pro '.$productNumber,
            'slug' => $productNumber === 0 ? 'cyberbook-pro' : 'cyberbook-pro-'.$productNumber,
            'sku' => $productNumber === 0 ? 'CBP-001' : 'CBP-001-'.$productNumber,
            'price' => 1200,
            'stock' => 6,
            'is_active' => true,
            'requires_advance_payment' => false,
        ], $attributes));
    }
}
