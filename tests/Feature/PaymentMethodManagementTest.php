<?php

namespace Tests\Feature;

use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentMethodManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_super_admins_can_open_payment_method_management(): void
    {
        $this->get(route('admin.payment-methods.index'))
            ->assertRedirect(route('login'));

        $customer = User::factory()->create();
        $this->actingAs($customer)
            ->get(route('admin.payment-methods.index'))
            ->assertForbidden();

        $superAdmin = User::factory()->superAdmin()->create();
        $this->actingAs($superAdmin)
            ->get(route('admin.payment-methods.index'))
            ->assertOk()
            ->assertViewIs('admin.payment-methods.index')
            ->assertSeeText('Configured methods')
            ->assertSee('name="code"', false)
            ->assertSee('name="payment_methods[', false);
    }

    public function test_super_admin_can_create_payment_method_and_publish_its_qr_image(): void
    {
        Storage::fake('public');
        $superAdmin = User::factory()->superAdmin()->create();
        $qrImage = $this->fakeQrImage();
        $qrImageData = $qrImage->get();

        $this->actingAs($superAdmin)
            ->post(route('admin.payment-methods.store'), $this->paymentMethodPayload([
                'qr_image' => $qrImage,
            ]))
            ->assertRedirect(route('admin.payment-methods.index'))
            ->assertSessionHas('status');

        $paymentMethod = PaymentMethod::query()->where('code', 'manual_transfer')->firstOrFail();

        $this->assertSame('Manual transfer', $paymentMethod->name['en']);
        $this->assertSame('123456789', $paymentMethod->payment_number);
        $this->assertTrue($paymentMethod->requires_proof);
        $this->assertTrue($paymentMethod->is_active);
        $this->assertSame(60, $paymentMethod->sort_order);
        $this->assertNull($paymentMethod->qr_image_path);
        $this->assertSame($qrImageData, $paymentMethod->qrImage->file_data);
        $this->assertDatabaseHas('payment_method_qr_images', [
            'payment_method_id' => $paymentMethod->id,
            'mime_type' => 'image/png',
        ]);
        $this->assertSame([], Storage::disk('public')->allFiles('payment-methods'));

        $response = $this->get(route('payment-methods.qr-image', $paymentMethod));
        $response->assertOk()->assertHeader('content-type', 'image/png');
        $this->assertSame($qrImageData, $response->getContent());
    }

    public function test_super_admin_can_edit_payment_method_details_and_replace_its_qr_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('payment-methods/original.png', 'original image');
        $paymentMethod = PaymentMethod::factory()->create([
            'code' => 'manual_transfer',
            'qr_image_path' => 'payment-methods/original.png',
        ]);
        $superAdmin = User::factory()->superAdmin()->create();
        $qrImage = $this->fakeQrImage();
        $qrImageData = $qrImage->get();

        $this->actingAs($superAdmin)
            ->put(route('admin.payment-methods.update', $paymentMethod), [
                'payment_methods' => [
                    $paymentMethod->id => [
                        'name' => [
                            'en' => 'Updated transfer',
                            'bn' => 'আপডেট ট্রান্সফার',
                            'ar' => 'تحويل محدث',
                        ],
                        'description' => [
                            'en' => 'Updated instructions.',
                            'bn' => 'আপডেট নির্দেশনা।',
                            'ar' => 'تعليمات محدثة.',
                        ],
                        'payment_number' => '987654321',
                        'qr_image' => $qrImage,
                        'requires_proof' => '0',
                        'is_active' => '0',
                        'sort_order' => '25',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.payment-methods.index'))
            ->assertSessionHas('status');

        $paymentMethod->refresh();
        $this->assertSame('Updated transfer', $paymentMethod->name['en']);
        $this->assertSame('987654321', $paymentMethod->payment_number);
        $this->assertFalse($paymentMethod->requires_proof);
        $this->assertFalse($paymentMethod->is_active);
        $this->assertSame(25, $paymentMethod->sort_order);
        $this->assertNull($paymentMethod->qr_image_path);
        $this->assertSame($qrImageData, $paymentMethod->qrImage->file_data);
        Storage::disk('public')->assertExists('payment-methods/original.png');

        $this->actingAs($superAdmin)
            ->put(route('admin.payment-methods.update', $paymentMethod), [
                'payment_methods' => [
                    $paymentMethod->id => [
                        'name' => $paymentMethod->name,
                        'description' => $paymentMethod->description,
                        'payment_number' => $paymentMethod->payment_number,
                        'requires_proof' => '0',
                        'is_active' => '1',
                        'sort_order' => '25',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.payment-methods.index'))
            ->assertSessionHas('status');

        $this->assertTrue($paymentMethod->fresh()->is_active);
        $this->assertSame($qrImageData, $paymentMethod->fresh()->qrImage->file_data);
    }

    public function test_super_admin_can_remove_a_qr_image_without_deleting_the_method(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('payment-methods/remove.png', 'image content');
        $paymentMethod = PaymentMethod::factory()->create([
            'qr_image_path' => 'payment-methods/remove.png',
        ]);
        $paymentMethod->qrImage()->create([
            'mime_type' => 'image/png',
            'file_data' => $this->fakeQrImage()->get(),
        ]);
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->put(route('admin.payment-methods.update', $paymentMethod), [
                'payment_methods' => [
                    $paymentMethod->id => [
                        'name' => $paymentMethod->name,
                        'description' => $paymentMethod->description,
                        'payment_number' => $paymentMethod->payment_number,
                        'remove_qr_image' => '1',
                        'requires_proof' => '0',
                        'is_active' => '1',
                        'sort_order' => '100',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.payment-methods.index'))
            ->assertSessionHas('status');

        $this->assertNull($paymentMethod->fresh()->qr_image_path);
        $this->assertFalse($paymentMethod->fresh()->qrImage()->exists());
        Storage::disk('public')->assertExists('payment-methods/remove.png');
        $this->assertDatabaseHas('payment_methods', ['id' => $paymentMethod->id]);
    }

    public function test_legacy_qr_image_is_backfilled_and_served_from_the_database(): void
    {
        $paymentMethod = PaymentMethod::query()->where('code', 'bangla_qr')->firstOrFail();
        $expectedImage = file_get_contents(public_path('img/bangla-qr.png'));

        $this->assertSame($expectedImage, $paymentMethod->qrImage->file_data);

        $response = $this->get(route('payment-methods.qr-image', $paymentMethod));
        $response->assertOk()->assertHeader('content-type', 'image/png');
        $this->assertSame($expectedImage, $response->getContent());
    }

    public function test_super_admin_cannot_deactivate_the_last_active_payment_method(): void
    {
        PaymentMethod::query()
            ->where('code', '!=', 'cod')
            ->update(['is_active' => false]);
        $paymentMethod = PaymentMethod::query()->where('code', 'cod')->firstOrFail();
        $superAdmin = User::factory()->superAdmin()->create();

        $this->from(route('admin.payment-methods.index'))
            ->actingAs($superAdmin)
            ->put(route('admin.payment-methods.update', $paymentMethod), [
                'payment_methods' => [
                    $paymentMethod->id => [
                        'name' => $paymentMethod->name,
                        'description' => $paymentMethod->description,
                        'payment_number' => '',
                        'requires_proof' => '0',
                        'is_active' => '0',
                        'sort_order' => '10',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.payment-methods.index'))
            ->assertSessionHasErrors('payment_methods.'.$paymentMethod->id.'.is_active');

        $this->assertTrue($paymentMethod->fresh()->is_active);
    }

    /**
     * @return array<string, mixed>
     */
    private function paymentMethodPayload(array $overrides = []): array
    {
        return array_replace_recursive([
            'code' => 'manual_transfer',
            'name' => [
                'en' => 'Manual transfer',
                'bn' => 'ম্যানুয়াল ট্রান্সফার',
                'ar' => 'تحويل يدوي',
            ],
            'description' => [
                'en' => 'Transfer using these details.',
                'bn' => 'এই তথ্য ব্যবহার করে ট্রান্সফার করুন।',
                'ar' => 'حوّل باستخدام هذه البيانات.',
            ],
            'payment_number' => '123456789',
            'requires_proof' => '1',
            'is_active' => '1',
            'sort_order' => '60',
        ], $overrides);
    }

    private function fakeQrImage(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'payment-qr.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jXioAAAAASUVORK5CYII='),
        );
    }
}
