<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_an_order_and_reserve_product_stock(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $product = $this->createProduct(stock: 5);

        $this->actingAs($superAdmin)
            ->post(route('admin.orders.store'), $this->orderPayload([
                'items' => [[
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => '120.00',
                    'quantity' => 2,
                ], [
                    'product_id' => '',
                    'product_name' => 'Custom line',
                    'unit_price' => '30.00',
                    'quantity' => 1,
                ]],
            ]))
            ->assertRedirect(route('admin.orders.index'))
            ->assertSessionHas('status');

        $order = Order::query()->where('customer_phone', '01700000000')->firstOrFail();

        $this->assertSame(270.0, (float) $order->subtotal);
        $this->assertSame(370.0, (float) $order->total);
        $this->assertCount(2, $order->items);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'subtotal' => 240,
        ]);
        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_super_admin_can_edit_order_details_and_items_without_losing_payment_or_shipment_timestamps(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $product = $this->createProduct(stock: 10);
        $order = $this->createOrder($product, quantity: 2, attributes: [
            'paid_at' => '2026-01-15 10:00:00',
            'shipped_at' => '2026-01-16 10:00:00',
        ]);
        $item = $order->items()->firstOrFail();

        $this->actingAs($superAdmin)
            ->put(route('admin.orders.update', $order), $this->orderPayload([
                'number' => $order->number,
                'customer_name' => 'Updated customer',
                'customer_email' => 'updated@example.com',
                'shipping_address' => 'Updated delivery address',
                'payment_status' => 'refunded',
                'status' => 'processing',
                'payment_method' => 'bkash',
                'shipping' => '7.00',
                'discount' => '2.00',
                'shipment_status' => 'in_transit',
                'courier' => 'FastShip',
                'tracking_number' => 'TRACK-UPDATED',
                'items' => [[
                    'id' => $item->id,
                    'product_id' => $product->id,
                    'product_name' => 'Updated snapshot',
                    'unit_price' => '15.00',
                    'quantity' => 3,
                ]],
            ]))
            ->assertRedirect(route('admin.orders.index'))
            ->assertSessionHas('status');

        $order->refresh();
        $this->assertSame('Updated customer', $order->customer_name);
        $this->assertSame('Updated delivery address', $order->shipping_address);
        $this->assertSame('refunded', $order->payment_status);
        $this->assertSame('processing', $order->status);
        $this->assertSame(45.0, (float) $order->subtotal);
        $this->assertSame(50.0, (float) $order->total);
        $this->assertSame('2026-01-15 10:00:00', $order->paid_at->format('Y-m-d H:i:s'));
        $this->assertSame('2026-01-16 10:00:00', $order->shipped_at->format('Y-m-d H:i:s'));
        $this->assertDatabaseHas('order_items', [
            'id' => $item->id,
            'product_name' => 'Updated snapshot',
            'quantity' => 3,
            'subtotal' => 45,
        ]);
        $this->assertSame(7, $product->fresh()->stock);
    }

    public function test_super_admin_can_keep_an_inactive_payment_method_on_a_historical_order(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $product = $this->createProduct();
        $order = $this->createOrder($product, attributes: ['payment_method' => 'bank']);
        $item = $order->items()->firstOrFail();

        $this->actingAs($superAdmin)
            ->put(route('admin.orders.update', $order), $this->orderPayload([
                'number' => $order->number,
                'payment_method' => 'bank',
                'items' => [[
                    'id' => $item->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => '120.00',
                    'quantity' => 1,
                ]],
            ]))
            ->assertRedirect(route('admin.orders.index'))
            ->assertSessionHas('status');

        $this->assertSame('bank', $order->fresh()->payment_method);
        $this->assertSame('Bank', $order->fresh()->paymentMethodLabel());
    }

    public function test_super_admin_cannot_create_an_order_with_an_inactive_payment_method(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $product = $this->createProduct();

        $this->actingAs($superAdmin)
            ->from(route('admin.orders.index'))
            ->post(route('admin.orders.store'), $this->orderPayload([
                'payment_method' => 'bank',
                'items' => [[
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => '120.00',
                    'quantity' => 1,
                ]],
            ]))
            ->assertRedirect(route('admin.orders.index'))
            ->assertSessionHasErrors('payment_method');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_super_admin_can_update_order_with_a_json_response(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $product = $this->createProduct(stock: 10);
        $order = $this->createOrder($product, quantity: 1);

        $this->actingAs($superAdmin)
            ->postJson(route('admin.orders.update', $order), $this->orderPayload([
                '_method' => 'PUT',
                'number' => $order->number,
                'customer_name' => 'Autosaved Customer',
                'items' => [[
                    'product_id' => '',
                    'product_name' => 'Autosaved custom item',
                    'unit_price' => '240.00',
                    'quantity' => 1,
                ]],
            ]))
            ->assertOk()
            ->assertJsonPath('message', 'Order updated.')
            ->assertJsonPath('order.customer_name', 'Autosaved Customer')
            ->assertJsonPath('order.subtotal', '240.00')
            ->assertJsonPath('order.total', '340.00')
            ->assertJsonPath('order.item_count', 1)
            ->assertJsonPath('order.retained_item_count', 1);

        $this->assertSame('Autosaved Customer', $order->fresh()->customer_name);
        $this->assertSame(10, $product->fresh()->stock);
        $this->assertCount(1, $order->allItems()->whereNotNull('removed_at')->get());
    }

    public function test_insufficient_stock_rejects_order_item_changes_without_changing_existing_data(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $reservedProduct = $this->createProduct(stock: 10);
        $unavailableProduct = $this->createProduct(stock: 1, name: 'Almost sold out');
        $order = $this->createOrder($reservedProduct, quantity: 2);
        $item = $order->items()->firstOrFail();

        $this->actingAs($superAdmin)
            ->from(route('admin.orders.index'))
            ->put(route('admin.orders.update', $order), $this->orderPayload([
                'number' => $order->number,
                'customer_name' => 'Should not be saved',
                'items' => [[
                    'id' => $item->id,
                    'product_id' => $unavailableProduct->id,
                    'product_name' => $unavailableProduct->name,
                    'unit_price' => '120.00',
                    'quantity' => 2,
                ]],
            ]))
            ->assertRedirect(route('admin.orders.index'))
            ->assertSessionHasErrors('items');

        $this->assertSame('Customer Name', $order->fresh()->customer_name);
        $this->assertSame(8, $reservedProduct->fresh()->stock);
        $this->assertSame(1, $unavailableProduct->fresh()->stock);
        $this->assertDatabaseHas('order_items', [
            'id' => $item->id,
            'product_id' => $reservedProduct->id,
            'quantity' => 2,
        ]);
    }

    public function test_removing_an_order_item_archives_its_record_and_restores_reserved_stock(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $product = $this->createProduct(stock: 10);
        $order = $this->createOrder($product, quantity: 2);

        $this->actingAs($superAdmin)
            ->put(route('admin.orders.update', $order), $this->orderPayload([
                'number' => $order->number,
                'items' => [[
                    'product_name' => 'Replacement line',
                    'unit_price' => '20.00',
                    'quantity' => 1,
                ]],
            ]))
            ->assertRedirect(route('admin.orders.index'));

        $order->refresh();
        $this->assertDatabaseCount('order_items', 2);
        $this->assertCount(1, $order->items);
        $this->assertCount(1, $order->allItems()->whereNotNull('removed_at')->get());
        $this->assertSame(10, $product->fresh()->stock);
        $this->assertSame(20.0, (float) $order->subtotal);
    }

    public function test_archiving_and_restoring_keeps_order_and_item_records_visible_to_the_customer(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $customer = User::factory()->create();
        $product = $this->createProduct();
        $order = $this->createOrder($product, quantity: 1, attributes: [
            'user_id' => $customer->id,
        ]);
        $itemId = $order->items()->value('id');

        $this->actingAs($superAdmin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.archive', $order))
            ->assertRedirect(route('admin.orders.index'));

        $this->assertDatabaseHas('orders', ['id' => $order->id]);
        $this->assertDatabaseHas('order_items', ['id' => $itemId]);

        $this->actingAs($customer)
            ->get(route('orders.track', $order))
            ->assertOk()
            ->assertSeeText($order->number);

        $this->actingAs($superAdmin)
            ->from(route('admin.orders.index'))
            ->patch(route('admin.orders.restore', $order))
            ->assertRedirect(route('admin.orders.index'));

        $this->assertNull($order->fresh()->archived_at);
    }

    public function test_order_filters_and_csv_export_respect_filters_and_escape_spreadsheet_formulas(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $product = $this->createProduct();
        $matchingOrder = $this->createOrder($product, attributes: [
            'customer_name' => '=HYPERLINK("https://example.test","open")',
        ]);
        $otherOrder = $this->createOrder($product, attributes: [
            'number' => 'CT-OTHER-ORDER',
            'customer_phone' => '998877',
            'customer_email' => 'other@example.com',
            'status' => 'cancelled',
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.orders.index', ['status' => 'pending', 'search' => $matchingOrder->number]))
            ->assertOk()
            ->assertSeeText($matchingOrder->number)
            ->assertSee('data-order-items', false)
            ->assertSee('data-add-order-item', false)
            ->assertSee('data-order-quantity="1"', false)
            ->assertSee('data-item-subtotal', false)
            ->assertDontSee('data-order-autosave', false)
            ->assertDontSee('data-order-save-status', false)
            ->assertSeeText('Changes are saved when you select Save now.')
            ->assertSeeText('Save now')
            ->assertDontSeeText($otherOrder->number);

        $this->get(route('admin.orders.index', ['search' => '0', 'archive' => 'all']))
            ->assertOk()
            ->assertSeeText($matchingOrder->number)
            ->assertDontSeeText($otherOrder->number);

        $response = $this->get(route('admin.orders.export', ['status' => 'pending']));

        $response->assertDownload();
        $csv = $response->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK(", $csv);
        $this->assertStringContainsString($matchingOrder->number, $csv);
        $this->assertStringNotContainsString($otherOrder->number, $csv);
    }

    public function test_order_update_rejects_an_item_from_another_order(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $firstProduct = $this->createProduct();
        $secondProduct = $this->createProduct(name: 'Second Product');
        $firstOrder = $this->createOrder($firstProduct);
        $secondOrder = $this->createOrder($secondProduct);
        $foreignItem = $secondOrder->items()->firstOrFail();

        $this->actingAs($superAdmin)
            ->from(route('admin.orders.index'))
            ->put(route('admin.orders.update', $firstOrder), $this->orderPayload([
                'number' => $firstOrder->number,
                'items' => [[
                    'id' => $foreignItem->id,
                    'product_id' => $secondProduct->id,
                    'product_name' => $foreignItem->product_name,
                    'unit_price' => $foreignItem->unit_price,
                    'quantity' => $foreignItem->quantity,
                ]],
            ]))
            ->assertRedirect(route('admin.orders.index'))
            ->assertSessionHasErrors('items');

        $this->assertSame('Customer Name', $firstOrder->fresh()->customer_name);
        $this->assertDatabaseHas('order_items', [
            'id' => $foreignItem->id,
            'order_id' => $secondOrder->id,
        ]);
    }

    public function test_customer_cannot_create_or_export_admin_orders(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->post(route('admin.orders.store'), [])
            ->assertForbidden();

        $this->get(route('admin.orders.export'))
            ->assertForbidden();
    }

    public function test_payment_proof_is_downloadable_only_by_a_super_admin(): void
    {
        $product = $this->createProduct();
        $proofData = $this->fakePaymentProof()->get();
        $order = $this->createOrder($product, attributes: [
            'payment_method' => 'bangla_qr',
        ]);
        $order->paymentProof()->create([
            'mime_type' => 'image/png',
            'file_data' => $proofData,
        ]);
        $proofUrl = route('admin.orders.payment-proof', $order);
        $previewUrl = route('admin.orders.payment-proof.preview', $order);

        $this->get($proofUrl)->assertRedirect(route('login'));
        $this->get($previewUrl)->assertRedirect(route('login'));

        $superAdmin = User::factory()->superAdmin()->create();
        $this->actingAs($superAdmin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($proofUrl, false)
            ->assertSee($previewUrl, false)
            ->assertSeeText('Preview payment screenshot')
            ->assertSeeText('Download payment screenshot');

        $this->get($previewUrl)
            ->assertOk()
            ->assertHeader('content-type', 'image/png')
            ->assertHeader('content-disposition', 'inline; filename="payment-proof-preview.png"')
            ->assertHeader('x-content-type-options', 'nosniff');

        $download = $this->get($proofUrl);
        $download->assertDownload('payment-proof-'.$order->number.'.png');
        $this->assertSame($proofData, $download->streamedContent());

        $this->actingAs(User::factory()->create())
            ->get($proofUrl)
            ->assertForbidden();

        $this->get($previewUrl)->assertForbidden();
    }

    public function test_legacy_filesystem_payment_proof_remains_downloadable(): void
    {
        Storage::fake('local');
        $product = $this->createProduct();
        $proofPath = $this->fakePaymentProof()->store('payment-proofs', 'local');
        $order = $this->createOrder($product, attributes: [
            'payment_method' => 'bangla_qr',
            'payment_proof_path' => $proofPath,
        ]);

        $download = $this->actingAs(User::factory()->superAdmin()->create())
            ->get(route('admin.orders.payment-proof', $order));

        $download->assertDownload('payment-proof-'.$order->number.'.png');
        $this->assertSame(Storage::disk('local')->get($proofPath), $download->streamedContent());
    }

    /**
     * @return array<string, mixed>
     */
    private function orderPayload(array $overrides = []): array
    {
        return array_replace([
            'number' => '',
            'customer_name' => 'Customer Name',
            'customer_email' => '',
            'customer_phone' => '01700000000',
            'shipping_address' => 'House 1, Dhaka',
            'division' => '',
            'district' => '',
            'area_name' => '',
            'house_street' => '',
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'pending',
            'shipping' => '100.00',
            'discount' => '0.00',
            'courier' => '',
            'tracking_number' => '',
            'shipment_status' => 'not_shipped',
            'items' => [],
        ], $overrides);
    }

    private function fakePaymentProof(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'payment-proof.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jXioAAAAASUVORK5CYII='),
        );
    }

    private function createProduct(int $stock = 10, string $name = 'Test Product'): Product
    {
        $categoryNumber = Category::query()->count() + 1;
        $productNumber = Product::query()->count() + 1;
        $category = Category::create([
            'name' => 'Test category',
            'slug' => 'test-category-'.$categoryNumber,
            'is_active' => true,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'name' => $name,
            'slug' => 'test-product-'.$productNumber,
            'sku' => 'TEST-'.$productNumber,
            'price' => 120,
            'stock' => $stock,
            'is_active' => true,
        ]);
    }

    private function createOrder(Product $product, int $quantity = 1, array $attributes = []): Order
    {
        $orderNumber = Order::query()->count() + 1;
        $order = Order::create(array_replace([
            'number' => 'CT-TEST-'.str_pad((string) $orderNumber, 4, '0', STR_PAD_LEFT),
            'customer_name' => 'Customer Name',
            'customer_email' => 'customer@example.com',
            'customer_phone' => '01700000000',
            'shipping_address' => 'House 1, Dhaka',
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'pending',
            'subtotal' => 120 * $quantity,
            'shipping' => 100,
            'discount' => 0,
            'total' => (120 * $quantity) + 100,
            'shipment_status' => 'not_shipped',
        ], $attributes));

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => 120,
            'quantity' => $quantity,
            'subtotal' => 120 * $quantity,
        ]);
        $product->decrement('stock', $quantity);

        return $order;
    }
}
