<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\SoftService;
use App\Models\SoftServiceRequirement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SoftServiceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_soft_service_list_shows_only_active_services(): void
    {
        SoftService::factory()->create([
            'title' => 'Alder design service',
            'sort_order' => 100,
            'is_active' => true,
        ]);
        SoftService::factory()->create([
            'title' => 'Cedar advertising service',
            'sort_order' => 101,
            'is_active' => true,
        ]);
        SoftService::factory()->create([
            'title' => 'Hidden service',
            'sort_order' => 102,
            'is_active' => false,
        ]);

        $this->get(route('digital-services.index'))
            ->assertOk()
            ->assertSeeText('Digital Services')
            ->assertSeeText('Alder design service')
            ->assertSeeText('Cedar advertising service')
            ->assertDontSeeText('Hidden service')
            ->assertSeeInOrder(['Alder design service', 'Cedar advertising service']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('digital-services.index'), false);
    }

    public function test_home_shows_active_services_in_order_and_hides_inactive_services(): void
    {
        SoftService::factory()->create([
            'title' => 'Alder design service',
            'sort_order' => 100,
            'is_active' => true,
        ]);
        SoftService::factory()->create([
            'title' => 'Cedar advertising service',
            'sort_order' => 101,
            'is_active' => true,
        ]);
        SoftService::factory()->create([
            'title' => 'Hidden service',
            'sort_order' => 102,
            'is_active' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Digital Services')
            ->assertSee('<div data-soft-service-section>', false)
            ->assertDontSeeText('Demo service')
            ->assertSeeInOrder(['id="mobile-soft-services"', 'id="mobile-featured"'])
            ->assertSeeInOrder(['id="soft-services"', 'id="featured"'])
            ->assertSeeText('পেপস্টোর ডিজাইন')
            ->assertSeeText('ফেসবুক পেজ ভেরিফিকেশন')
            ->assertSeeText('ফেসবুক আইডি ভেরিফিকেশন')
            ->assertSeeText('অ্যাডভার্টাইজিং')
            ->assertSeeInOrder(['Alder design service', 'Cedar advertising service'])
            ->assertDontSeeText('Hidden service');
    }

    public function test_home_hides_service_descriptions_and_detail_page_escapes_them(): void
    {
        $service = SoftService::factory()->create([
            'title' => '<script>alert(1)</script>',
            'description' => '<img src=x onerror=alert(1)>',
            'sort_order' => 100,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);

        $this->get(route('digital-services.show', $service))
            ->assertOk()
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    public function test_service_translations_are_saved_and_rendered_in_the_selected_language(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $translations = [
            'title' => [
                'en' => 'Online Store Design',
                'bn' => 'অনলাইন স্টোর ডিজাইন',
                'ar' => 'تصميم متجر إلكتروني',
            ],
            'description' => [
                'en' => 'Custom design for your online store.',
                'bn' => 'আপনার অনলাইন স্টোরের জন্য কাস্টম ডিজাইন।',
                'ar' => 'تصميم مخصص لمتجرك الإلكتروني.',
            ],
        ];

        $this->actingAs($superAdmin)
            ->post(route('admin.soft-services.store'), [
                'translations' => $translations,
                'sort_order' => 20,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.soft-services.index'));

        $service = SoftService::query()->where('title', 'অনলাইন স্টোর ডিজাইন')->firstOrFail();
        $this->assertModelExists($service);
        $this->assertSame($translations, $service->translations);

        $this->withSession(['locale' => 'en'])
            ->get(route('digital-services.index'))
            ->assertOk()
            ->assertSeeText('Online Store Design')
            ->assertSeeText('Custom design for your online store.')
            ->assertDontSeeText('অনলাইন স্টোর ডিজাইন');

        $this->withSession(['locale' => 'ar'])
            ->get(route('digital-services.show', $service))
            ->assertOk()
            ->assertSee('lang="ar" dir="rtl"', false)
            ->assertSeeText('تصميم متجر إلكتروني')
            ->assertSeeText('تصميم مخصص لمتجرك الإلكتروني.');

        $this->withSession(['locale' => 'bn'])
            ->get(route('home'))
            ->assertOk()
            ->assertSeeText('অনলাইন স্টোর ডিজাইন');

        $this->assertSame(
            'Online Store Design',
            SoftService::query()->where('title', 'পেপস্টোর ডিজাইন')->firstOrFail()->translated('title', 'en'),
        );
    }

    public function test_service_creation_rejects_missing_locale_translations(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from(route('admin.soft-services.index'))
            ->post(route('admin.soft-services.store'), [
                'translations' => [
                    'title' => [
                        'en' => 'Online Store Design',
                        'bn' => 'অনলাইন স্টোর ডিজাইন',
                    ],
                    'description' => [
                        'en' => 'Custom design for your online store.',
                        'bn' => 'আপনার অনলাইন স্টোরের জন্য কাস্টম ডিজাইন।',
                        'ar' => 'تصميم مخصص لمتجرك الإلكتروني.',
                    ],
                ],
                'sort_order' => 20,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.soft-services.index'))
            ->assertSessionHasErrors('translations.title.ar');

        $this->assertDatabaseMissing('soft_services', ['title' => 'অনলাইন স্টোর ডিজাইন']);
    }

    public function test_super_admin_can_create_update_hide_and_delete_services(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->get(route('admin.soft-services.index'))
            ->assertOk()
            ->assertSeeText('Digital Services')
            ->assertSeeText('Add service')
            ->assertSee('data-requirement-editor', false)
            ->assertSee('data-requirements-container', false)
            ->assertSee('name="translations[title][en]"', false)
            ->assertSee('name="translations[description][ar]"', false)
            ->assertSee('name="image_url"', false)
            ->assertSee('name="media_links"', false)
            ->assertSee('value="file"', false)
            ->assertDontSee('name="media_files[]"', false)
            ->assertDontSee('type="file"', false)
            ->assertDontSee('enctype="multipart/form-data"', false);

        $this->post(route('admin.soft-services.store'), [
            'title' => 'Alder store design',
            'description' => 'Custom demo store design service.',
            'image_url' => 'https://cdn.example.test/alder-banner.jpg',
            'price' => '2500.00',
            'sort_order' => 20,
            'is_active' => '1',
        ])->assertRedirect(route('admin.soft-services.index'));

        $service = SoftService::where('title', 'Alder store design')->firstOrFail();
        $this->assertDatabaseHas('soft_services', [
            'id' => $service->id,
            'description' => 'Custom demo store design service.',
            'image_url' => 'https://cdn.example.test/alder-banner.jpg',
            'price' => '2500.00',
            'sort_order' => 20,
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['id="soft-services"', 'src="https://cdn.example.test/alder-banner.jpg"'], false);

        $this->put(route('admin.soft-services.update', $service), [
            'title' => 'Alder page verification',
            'description' => 'Guidance for page verification.',
            'price' => '',
            'sort_order' => 3,
        ])->assertRedirect(route('admin.soft-services.index'));

        $this->assertDatabaseHas('soft_services', [
            'id' => $service->id,
            'title' => 'Alder page verification',
            'description' => 'Guidance for page verification.',
            'price' => null,
            'sort_order' => 3,
            'is_active' => false,
        ]);

        $service->refresh();
        $this->delete(route('admin.soft-services.destroy', $service))
            ->assertRedirect(route('admin.soft-services.index'));

        $this->assertDatabaseMissing('soft_services', ['id' => $service->id]);
    }

    public function test_super_admin_can_open_the_database_backed_service_editor_by_slug(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $service = SoftService::query()->where('slug', 'pepstor-dijain')->firstOrFail();
        SoftService::factory()->create([
            'title' => 'Separate service',
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.soft-services.edit', $service))
            ->assertOk()
            ->assertSeeText('Online Store Design')
            ->assertSee('name="translations[title][bn]" value="পেপস্টোর ডিজাইন"', false)
            ->assertSee('action="'.route('admin.soft-services.update', $service).'"', false)
            ->assertDontSeeText('Separate service')
            ->assertDontSeeText('Add service');
    }

    public function test_customer_cannot_open_a_soft_service_editor(): void
    {
        $customer = User::factory()->create();
        $service = SoftService::query()->where('slug', 'pepstor-dijain')->firstOrFail();

        $this->actingAs($customer)
            ->get(route('admin.soft-services.edit', $service))
            ->assertForbidden();
    }

    public function test_super_admin_can_publish_multiple_remote_service_media_without_uploading_files(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->post(route('admin.soft-services.store'), [
                'title' => 'Alder design service',
                'description' => 'Custom digital design service.',
                'sort_order' => 20,
                'is_active' => '1',
                'media_links' => "https://youtu.be/aqz-KE-bpKQ\nhttps://photos.app.goo.gl/AbCdEf123456789\nhttps://lh3.googleusercontent.com/photo-id",
            ])
            ->assertRedirect(route('admin.soft-services.index'))
            ->assertSessionHas('status');

        $service = SoftService::query()->where('title', 'Alder design service')->firstOrFail();
        $this->assertDatabaseCount('soft_service_media', 3);
        $this->assertDatabaseHas('soft_service_media', [
            'soft_service_id' => $service->id,
            'media_url' => 'https://youtu.be/aqz-KE-bpKQ',
            'media_type' => 'video',
            'sort_order' => 0,
        ]);
        $this->assertDatabaseHas('soft_service_media', [
            'soft_service_id' => $service->id,
            'media_url' => 'https://photos.app.goo.gl/AbCdEf123456789',
            'media_type' => 'image',
            'sort_order' => 1,
        ]);
        $this->assertDatabaseHas('soft_service_media', [
            'soft_service_id' => $service->id,
            'media_url' => 'https://lh3.googleusercontent.com/photo-id',
            'media_type' => 'image',
            'sort_order' => 2,
        ]);
        $this->assertSame('https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ', $service->media->first()->youtubeEmbedUrl());
        $this->assertSame('https://img.youtube.com/vi/aqz-KE-bpKQ/hqdefault.jpg', $service->media->first()->youtubeThumbnailUrl());

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('src="https://img.youtube.com/vi/aqz-KE-bpKQ/hqdefault.jpg"', false)
            ->assertSee('src="https://lh3.googleusercontent.com/photo-id"', false)
            ->assertSee('data-story-carousel', false)
            ->assertSee('data-story-next', false)
            ->assertSee('aspect-video', false);

        $this->get(route('digital-services.show', $service))
            ->assertOk()
            ->assertSee('https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ', false)
            ->assertSee('src="https://lh3.googleusercontent.com/photo-id"', false)
            ->assertSee('href="https://photos.app.goo.gl/AbCdEf123456789"', false)
            ->assertSee('data-story-next', false)
            ->assertSee('aspect-video', false);

        $this->get(route('admin.soft-services.index'))
            ->assertOk()
            ->assertSee('https://youtu.be/aqz-KE-bpKQ', false)
            ->assertSee('name="remove_media_ids[]"', false)
            ->assertSee('aspect-video', false);

        $customer = User::factory()->create();
        $cartSession = ['cart' => ['service:'.$service->id => 1]];
        $this->actingAs($customer)
            ->withSession($cartSession)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('src="https://img.youtube.com/vi/aqz-KE-bpKQ/hqdefault.jpg"', false)
            ->assertSee('aspect-video', false);

        $this->actingAs($customer)
            ->withSession($cartSession)
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('src="https://img.youtube.com/vi/aqz-KE-bpKQ/hqdefault.jpg"', false)
            ->assertSee('aspect-video', false);
    }

    public function test_super_admin_can_add_and_remove_service_media_and_legacy_banners(): void
    {
        Storage::fake('public');
        $legacyBannerPath = 'soft-services/original.png';
        Storage::disk('public')->put($legacyBannerPath, 'original banner');
        $service = SoftService::factory()->create([
            'banner_image_path' => $legacyBannerPath,
        ]);
        $originalMedia = $service->media()->create([
            'media_url' => 'https://youtu.be/aqz-KE-bpKQ',
            'media_type' => 'video',
            'sort_order' => 0,
        ]);
        $superAdmin = User::factory()->superAdmin()->create();
        $servicePayload = [
            'title' => $service->title,
            'description' => $service->description,
            'sort_order' => $service->sort_order,
            'is_active' => '1',
        ];

        $this->actingAs($superAdmin)
            ->put(route('admin.soft-services.update', $service), $servicePayload + [
                'remove_media_ids' => [$originalMedia->id],
                'media_links' => 'https://photos.app.goo.gl/NewShareId12345',
                'remove_banner_image' => '1',
            ])
            ->assertRedirect(route('admin.soft-services.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('soft_service_media', ['id' => $originalMedia->id]);
        $this->assertDatabaseHas('soft_service_media', [
            'soft_service_id' => $service->id,
            'media_url' => 'https://photos.app.goo.gl/NewShareId12345',
            'media_type' => 'image',
            'sort_order' => 0,
        ]);
        $this->assertNull($service->fresh()->banner_image_path);
        Storage::disk('public')->assertMissing($legacyBannerPath);
    }

    public function test_legacy_file_backed_service_media_remains_visible_without_admin_upload_controls(): void
    {
        Storage::fake('public');
        $filePath = 'soft-services/legacy-media.png';
        Storage::disk('public')->put($filePath, 'legacy media image');
        $service = SoftService::factory()->create();
        $service->media()->create([
            'file_path' => $filePath,
            'media_url' => null,
            'media_type' => 'image',
            'sort_order' => 0,
        ]);
        $superAdmin = User::factory()->superAdmin()->create();
        $media = $service->media()->firstOrFail();
        $photoUrl = url('storage/'.$media->file_path);
        $this->assertSame($photoUrl, $media->imageUrl());

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('src="'.$photoUrl.'"', false);
        $this->get(route('digital-services.show', $service))
            ->assertOk()
            ->assertSee('src="'.$photoUrl.'"', false);
        $this->actingAs($superAdmin)
            ->get(route('admin.soft-services.index'))
            ->assertOk()
            ->assertSee('src="'.$photoUrl.'"', false)
            ->assertDontSee('name="media_files[]"', false)
            ->assertDontSee('enctype="multipart/form-data"', false);
        $this->actingAs(User::factory()->create())
            ->withSession(['cart' => ['service:'.$service->id => 1]])
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('src="'.$photoUrl.'"', false);
        $this->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('src="'.$photoUrl.'"', false);
    }

    public function test_super_admin_cleans_up_legacy_file_backed_media_when_media_or_service_is_deleted(): void
    {
        Storage::fake('public');
        $superAdmin = User::factory()->superAdmin()->create();
        $firstPath = 'soft-services/legacy-media-to-remove.png';
        Storage::disk('public')->put($firstPath, 'legacy media image');
        $service = SoftService::factory()->create();
        $firstMedia = $service->media()->create([
            'file_path' => $firstPath,
            'media_url' => null,
            'media_type' => 'image',
            'sort_order' => 0,
        ]);

        $this->actingAs($superAdmin)
            ->put(route('admin.soft-services.update', $service), [
                'title' => $service->title,
                'description' => $service->description,
                'sort_order' => $service->sort_order,
                'remove_media_ids' => [$firstMedia->id],
            ])->assertRedirect(route('admin.soft-services.index'));

        $this->assertDatabaseMissing('soft_service_media', ['id' => $firstMedia->id]);
        Storage::disk('public')->assertMissing($firstPath);

        $secondPath = 'soft-services/legacy-media-on-deleted-service.png';
        Storage::disk('public')->put($secondPath, 'legacy media image');
        $anotherService = SoftService::factory()->create();
        $anotherService->media()->create([
            'file_path' => $secondPath,
            'media_url' => null,
            'media_type' => 'image',
            'sort_order' => 0,
        ]);
        $this->delete(route('admin.soft-services.destroy', $anotherService))
            ->assertRedirect(route('admin.soft-services.index'));

        $this->assertDatabaseMissing('soft_services', ['id' => $anotherService->id]);
        Storage::disk('public')->assertMissing($secondPath);
    }

    public function test_super_admin_deletes_a_service_banner_with_its_service(): void
    {
        Storage::fake('public');
        $bannerImagePath = 'soft-services/deleted.png';
        Storage::disk('public')->put($bannerImagePath, 'banner image');
        $service = SoftService::factory()->create([
            'banner_image_path' => $bannerImagePath,
        ]);
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->delete(route('admin.soft-services.destroy', $service))
            ->assertRedirect(route('admin.soft-services.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('soft_services', ['id' => $service->id]);
        Storage::disk('public')->assertMissing($bannerImagePath);
    }

    public function test_existing_uploaded_service_banners_remain_visible_and_persist_on_update(): void
    {
        $bannerImagePath = 'soft-services/legacy-banner.png';
        $service = SoftService::factory()->create([
            'image_url' => null,
            'banner_image_path' => $bannerImagePath,
            'is_active' => true,
        ]);
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->put(route('admin.soft-services.update', $service), [
                'title' => $service->title,
                'description' => $service->description,
                'sort_order' => $service->sort_order,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.soft-services.index'));

        $service->refresh();
        $legacyBannerUrl = url('storage/'.$bannerImagePath);
        $this->assertSame($bannerImagePath, $service->banner_image_path);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('src="'.$legacyBannerUrl.'"', false);
        $this->get(route('digital-services.show', $service))
            ->assertOk()
            ->assertSee('src="'.$legacyBannerUrl.'"', false);
        $this->actingAs($superAdmin)
            ->get(route('admin.soft-services.index'))
            ->assertOk()
            ->assertSee('src="'.$legacyBannerUrl.'"', false)
            ->assertSeeText('Legacy uploaded banner');
    }

    public function test_existing_service_image_urls_remain_visible_without_remote_media(): void
    {
        $imageUrl = 'https://cdn.example.test/soft-service-banner.jpg';
        $service = SoftService::factory()->create([
            'image_url' => $imageUrl,
            'banner_image_path' => null,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('src="'.$imageUrl.'"', false)
            ->assertSee('aspect-video', false);

        $this->get(route('digital-services.show', $service))
            ->assertOk()
            ->assertSee('src="'.$imageUrl.'"', false)
            ->assertSee('aspect-video', false);
    }

    public function test_super_admin_can_set_a_service_banner_image_url_and_show_it_on_homepage(): void
    {
        $service = SoftService::factory()->create([
            'image_url' => null,
            'banner_image_path' => null,
            'is_active' => true,
        ]);
        $superAdmin = User::factory()->superAdmin()->create();
        $imageUrl = 'https://cdn.example.test/service-banner.jpg';

        $this->actingAs($superAdmin)
            ->put(route('admin.soft-services.update', $service), [
                'title' => $service->title,
                'description' => $service->description,
                'image_url' => $imageUrl,
                'sort_order' => $service->sort_order,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.soft-services.index'));

        $this->assertDatabaseHas('soft_services', [
            'id' => $service->id,
            'image_url' => $imageUrl,
        ]);
        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['id="soft-services"', 'src="'.$imageUrl.'"'], false);
    }

    public function test_super_admin_can_create_and_update_a_service_with_a_long_banner_url(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $firstImageUrl = 'https://cdn.example.test/'.str_repeat('a', 280).'.jpg';
        $updatedImageUrl = 'https://cdn.example.test/'.str_repeat('b', 280).'.jpg';

        $this->actingAs($superAdmin)
            ->post(route('admin.soft-services.store'), [
                'title' => 'Long banner URL service',
                'description' => 'A service with a long banner URL.',
                'image_url' => $firstImageUrl,
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.soft-services.index'));

        $this->get(route('admin.soft-services.index'))
            ->assertOk()
            ->assertSeeText('Service created.');

        $service = SoftService::query()->where('title', 'Long banner URL service')->firstOrFail();
        $this->assertDatabaseHas('soft_services', [
            'id' => $service->id,
            'image_url' => $firstImageUrl,
        ]);

        $this->put(route('admin.soft-services.update', $service), [
            'title' => 'Long banner URL service',
            'description' => 'The service keeps its long banner URL.',
            'image_url' => $updatedImageUrl,
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('admin.soft-services.index'));

        $this->get(route('admin.soft-services.index'))
            ->assertOk()
            ->assertSeeText('Service updated.');

        $this->assertDatabaseHas('soft_services', [
            'id' => $service->id,
            'image_url' => $updatedImageUrl,
        ]);
    }

    public function test_super_admin_cannot_set_a_non_https_service_banner_image_url(): void
    {
        $service = SoftService::factory()->create([
            'image_url' => null,
            'is_active' => true,
        ]);
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from(route('admin.soft-services.index'))
            ->put(route('admin.soft-services.update', $service), [
                'title' => $service->title,
                'description' => $service->description,
                'image_url' => 'javascript:alert(1)',
                'sort_order' => $service->sort_order,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.soft-services.index'))
            ->assertInvalid(['image_url' => 'The image url field must be a valid URL.']);

        $this->assertDatabaseHas('soft_services', [
            'id' => $service->id,
            'image_url' => null,
        ]);
    }

    public function test_super_admin_cannot_upload_service_photos_or_banners(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $payload = [
            'title' => 'Uploaded media service',
            'description' => 'Service photos are not uploaded separately.',
            'sort_order' => 1,
            'banner_image' => UploadedFile::fake()->create('banner.png', 10, 'image/png'),
            'media_files' => [UploadedFile::fake()->createWithContent('media.png', 'not an image')],
        ];

        $this->actingAs($superAdmin)
            ->from(route('admin.soft-services.index'))
            ->post(route('admin.soft-services.store'), $payload)
            ->assertRedirect(route('admin.soft-services.index'))
            ->assertSessionHasErrors(['banner_image', 'media_files']);

        $this->assertDatabaseMissing('soft_services', ['title' => 'Uploaded media service']);
    }

    public function test_super_admin_cannot_add_unsupported_or_insecure_service_media_urls(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from(route('admin.soft-services.index'))
            ->post(route('admin.soft-services.store'), [
                'title' => 'Invalid media service',
                'description' => 'A service with invalid media links.',
                'sort_order' => 1,
                'media_links' => "https://example.com/image.jpg\nhttp://photos.app.goo.gl/AbCdEf123456789",
            ])
            ->assertRedirect(route('admin.soft-services.index'))
            ->assertSessionHasErrors(['media_urls.0', 'media_urls.1']);

        $this->assertDatabaseMissing('soft_services', ['title' => 'Invalid media service']);
        $this->assertDatabaseCount('soft_service_media', 0);
    }

    public function test_super_admin_cannot_create_a_service_with_more_than_ten_media_links(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $mediaLinks = implode("\n", array_fill(0, 11, 'https://youtu.be/aqz-KE-bpKQ'));

        $this->actingAs($superAdmin)
            ->from(route('admin.soft-services.index'))
            ->post(route('admin.soft-services.store'), [
                'title' => 'Too many media service',
                'description' => 'A service with too many media links.',
                'sort_order' => 1,
                'media_links' => $mediaLinks,
            ])
            ->assertRedirect(route('admin.soft-services.index'))
            ->assertSessionHasErrors('media_urls');

        $this->assertDatabaseMissing('soft_services', ['title' => 'Too many media service']);
        $this->assertDatabaseCount('soft_service_media', 0);
    }

    public function test_super_admin_cannot_add_media_past_the_service_limit(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $service = SoftService::factory()->create();
        foreach (range(0, 9) as $sortOrder) {
            $service->media()->create([
                'media_url' => 'https://youtu.be/aqz-KE-bpKQ',
                'media_type' => 'video',
                'sort_order' => $sortOrder,
            ]);
        }

        $this->actingAs($superAdmin)
            ->from(route('admin.soft-services.index'))
            ->put(route('admin.soft-services.update', $service), [
                'title' => $service->title,
                'description' => $service->description,
                'sort_order' => $service->sort_order,
                'is_active' => '1',
                'media_links' => 'https://photos.app.goo.gl/AbCdEf123456789',
            ])
            ->assertRedirect(route('admin.soft-services.index'))
            ->assertSessionHasErrors('media_links');

        $this->assertDatabaseCount('soft_service_media', 10);
    }

    public function test_super_admin_cannot_remove_media_owned_by_another_service(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $service = SoftService::factory()->create();
        $otherService = SoftService::factory()->create();
        $otherMedia = $otherService->media()->create([
            'media_url' => 'https://youtu.be/aqz-KE-bpKQ',
            'media_type' => 'video',
            'sort_order' => 0,
        ]);

        $this->actingAs($superAdmin)
            ->from(route('admin.soft-services.index'))
            ->put(route('admin.soft-services.update', $service), [
                'title' => $service->title,
                'description' => $service->description,
                'sort_order' => $service->sort_order,
                'remove_media_ids' => [$otherMedia->id],
            ])
            ->assertRedirect(route('admin.soft-services.index'))
            ->assertSessionHasErrors('remove_media_ids');

        $this->assertModelExists($otherMedia);
    }

    public function test_customer_adds_service_without_requirements_and_enters_them_at_checkout(): void
    {
        $service = SoftService::factory()->create([
            'title' => 'Facebook page verification',
            'slug' => 'facebook-page-verification',
            'price' => 5000,
            'is_active' => true,
        ]);
        $requirement = SoftServiceRequirement::create([
            'soft_service_id' => $service->id,
            'label' => 'Facebook profile link',
            'field_type' => 'url',
            'is_required' => true,
            'sort_order' => 0,
        ]);
        SoftServiceRequirement::create([
            'soft_service_id' => $service->id,
            'label' => 'Identity document',
            'field_type' => 'file',
            'is_required' => true,
            'sort_order' => 1,
        ]);

        $this->get(route('digital-services.show', $service))
            ->assertOk()
            ->assertSeeText('Facebook page verification')
            ->assertDontSeeText('Facebook profile link')
            ->assertDontSeeText('Identity document')
            ->assertSeeText('Advance payment is required');

        $response = $this->post(route('digital-services.cart.store', $service));

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('cart', ['service:'.$service->id => 1]);

        $this->get(route('checkout.create'))
            ->assertOk()
            ->assertSeeText('Facebook profile link')
            ->assertSeeText('Identity document')
            ->assertSee('name="requirements['.$service->id.']['.$requirement->id.']"', false);
    }

    public function test_digital_service_checkout_persists_requirements_in_the_database(): void
    {
        Storage::fake('local');
        $service = SoftService::factory()->create([
            'title' => 'Page verification',
            'slug' => 'page-verification',
            'price' => 5000,
            'is_active' => true,
        ]);
        $requirement = SoftServiceRequirement::create([
            'soft_service_id' => $service->id,
            'label' => 'Profile link',
            'field_type' => 'url',
            'is_required' => true,
            'sort_order' => 0,
        ]);
        $fileRequirement = SoftServiceRequirement::create([
            'soft_service_id' => $service->id,
            'label' => 'Identity document',
            'field_type' => 'file',
            'is_required' => true,
            'sort_order' => 1,
        ]);
        $paymentMethod = PaymentMethod::query()->where('code', 'bangla_qr')->firstOrFail();
        $uploadedFile = UploadedFile::fake()->createWithContent('identity-document.pdf', '%PDF-1.7 sample document');

        $this->withSession(['cart' => ['service:'.$service->id => 1]])
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('type="file"', false)
            ->assertSee('accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.odt,.ods,.odp"', false);

        $response = $this->withSession([
            'cart' => ['service:'.$service->id => 1],
            'service_requirements.'.$service->id => [
                $requirement->id => 'https://example.com/profile',
            ],
        ])
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'payment_method' => $paymentMethod->code,
                'payment_proof' => $this->fakePaymentProof(),
                'requirements' => [
                    $service->id => [
                        $requirement->id => 'https://example.com/profile',
                        $fileRequirement->id => $uploadedFile,
                    ],
                ],
            ]);

        $order = Order::query()->latest('id')->firstOrFail();
        $response->assertRedirect(route('checkout.success', $order));
        $order = Order::query()->latest('id')->firstOrFail();
        $item = $order->items()->firstOrFail();

        $this->assertSame($service->id, $item->soft_service_id);
        $this->assertDatabaseHas('order_item_requirements', [
            'order_item_id' => $item->id,
            'label' => 'Profile link',
            'value' => 'https://example.com/profile',
        ]);

        $fileRequirementValue = $item->requirements()->where('label', 'Identity document')->firstOrFail();
        $this->assertDatabaseHas('order_item_requirements', [
            'id' => $fileRequirementValue->id,
            'order_item_id' => $item->id,
            'label' => 'Identity document',
            'value' => 'identity-document.pdf',
            'file_path' => $fileRequirementValue->file_path,
        ]);
        Storage::disk('local')->assertExists($fileRequirementValue->file_path);
        $this->get(route('checkout.success', $order))
            ->assertOk()
            ->assertSeeText('identity-document.pdf');
        $this->get(route('order-requirements.download', ['order' => $order, 'requirement' => $fileRequirementValue]))
            ->assertDownload('identity-document.pdf');
        $this->actingAs(User::factory()->create())
            ->get(route('order-requirements.download', ['order' => $order, 'requirement' => $fileRequirementValue]))
            ->assertNotFound();
        $this->actingAs(User::factory()->superAdmin()->create())
            ->get(route('order-requirements.download', ['order' => $order, 'requirement' => $fileRequirementValue]))
            ->assertDownload('identity-document.pdf');
    }

    public function test_checkout_rejects_missing_unsupported_and_oversized_requirement_files(): void
    {
        Storage::fake('local');
        $service = SoftService::factory()->create(['is_active' => true]);
        $requirement = SoftServiceRequirement::create([
            'soft_service_id' => $service->id,
            'label' => 'Identity document',
            'field_type' => 'file',
            'is_required' => true,
            'sort_order' => 0,
        ]);
        $paymentMethod = PaymentMethod::query()->where('code', 'bangla_qr')->firstOrFail();
        $basePayload = [
            'customer_name' => 'Rafi Hasan',
            'customer_phone' => '01700000000',
            'payment_method' => $paymentMethod->code,
            'payment_proof' => $this->fakePaymentProof(),
        ];
        $cartSession = ['cart' => ['service:'.$service->id => 1]];
        $errorKey = 'requirements.'.$service->id.'.'.$requirement->id;

        $this->from(route('checkout.create'))
            ->withSession($cartSession)
            ->post(route('checkout.store'), $basePayload)
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors($errorKey);

        $this->from(route('checkout.create'))
            ->withSession($cartSession)
            ->post(route('checkout.store'), $basePayload + [
                'requirements' => [$service->id => [$requirement->id => UploadedFile::fake()->createWithContent('malware.exe', 'not an allowed file')]],
            ])
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors($errorKey);

        $this->from(route('checkout.create'))
            ->withSession($cartSession)
            ->post(route('checkout.store'), $basePayload + [
                'requirements' => [$service->id => [$requirement->id => UploadedFile::fake()->create('oversized.pdf', 10241)]],
            ])
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors($errorKey);

        $this->assertDatabaseCount('orders', 0);
        Storage::disk('local')->assertEmpty();
    }

    public function test_digital_service_checkout_requires_advance_payment_and_service_requirements(): void
    {
        $service = SoftService::factory()->create([
            'title' => 'Page verification',
            'slug' => 'page-verification',
            'price' => 5000,
            'is_active' => true,
        ]);
        $requirement = SoftServiceRequirement::create([
            'soft_service_id' => $service->id,
            'label' => 'Profile link',
            'field_type' => 'url',
            'is_required' => true,
            'sort_order' => 0,
        ]);

        $this->withSession([
            'cart' => ['service:'.$service->id => 1],
            'service_requirements.'.$service->id => [
                $requirement->id => 'https://example.com/profile',
            ],
        ])
            ->from(route('checkout.create'))
            ->post(route('checkout.store'), [
                'customer_name' => 'Rafi Hasan',
                'customer_phone' => '01700000000',
                'payment_method' => 'cod',
                'requirements' => [
                    $service->id => [
                        $requirement->id => 'https://example.com/profile',
                    ],
                ],
            ])
            ->assertRedirect(route('checkout.create'))
            ->assertSessionHasErrors('payment_method');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_digital_service_checkout_renders_payment_details_and_required_proof_input(): void
    {
        $service = SoftService::factory()->create([
            'is_active' => true,
        ]);

        $this->withSession(['cart' => ['service:'.$service->id => 1]])
            ->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('value="bangla_qr" data-payment-label="Bangla QR / Bank" data-payment-requires-proof="true"', false)
            ->assertSee('data-payment-details-method="bangla_qr"', false)
            ->assertSee('alt="QR code for Bangla QR / Bank"', false)
            ->assertSee('data-copy-payment-number="01575130424"', false)
            ->assertSee('name="payment_proof"', false)
            ->assertDontSee('value="cod" data-payment-label="Cash on delivery"', false);
    }

    public function test_super_admin_can_add_and_delete_service_requirement_boxes(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $service = SoftService::factory()->create([
            'title' => 'Store setup',
            'slug' => 'store-setup',
            'is_active' => true,
        ]);

        $this->actingAs($superAdmin)
            ->put(route('admin.soft-services.update', $service), [
                'title' => 'Store setup',
                'description' => 'Complete store setup.',
                'price' => '2500',
                'sort_order' => 1,
                'is_active' => '1',
                'requirements' => [
                    [
                        'label' => 'Store domain',
                        'field_type' => 'url',
                        'is_required' => '1',
                        'sort_order' => 0,
                    ],
                    [
                        'label' => 'Identity document',
                        'field_type' => 'file',
                        'is_required' => '1',
                        'sort_order' => 1,
                    ],
                ],
            ])
            ->assertRedirect(route('admin.soft-services.index'));

        $this->assertDatabaseHas('soft_service_requirements', [
            'soft_service_id' => $service->id,
            'label' => 'Store domain',
            'field_type' => 'url',
            'is_required' => true,
        ]);
        $this->assertDatabaseHas('soft_service_requirements', [
            'soft_service_id' => $service->id,
            'label' => 'Identity document',
            'field_type' => 'file',
            'is_required' => true,
        ]);
        $this->get(route('admin.soft-services.index'))
            ->assertOk()
            ->assertSee('value="file" selected', false);

        $this->actingAs($superAdmin)
            ->put(route('admin.soft-services.update', $service), [
                'title' => 'Store setup',
                'description' => 'Complete store setup.',
                'price' => '2500',
                'sort_order' => 1,
                'is_active' => '1',
                'requirements' => [],
            ])
            ->assertRedirect(route('admin.soft-services.index'));

        $this->assertDatabaseMissing('soft_service_requirements', [
            'soft_service_id' => $service->id,
        ]);
    }

    public function test_guest_is_redirected_from_soft_service_management(): void
    {
        $this->get(route('admin.soft-services.index'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_cannot_create_a_soft_service(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->post(route('admin.soft-services.store'), [
                'title' => 'Unauthorized service',
                'description' => 'This should not be saved.',
                'sort_order' => 1,
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('soft_services', ['title' => 'Unauthorized service']);
    }

    public function test_service_requires_a_title_description_and_sort_order(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $serviceCount = SoftService::count();

        $this->actingAs($superAdmin)
            ->from(route('admin.soft-services.index'))
            ->post(route('admin.soft-services.store'), [])
            ->assertSessionHasErrors(['title', 'description', 'sort_order']);

        $this->assertDatabaseCount('soft_services', $serviceCount);
    }

    public function test_service_rejects_a_negative_price(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from(route('admin.soft-services.index'))
            ->post(route('admin.soft-services.store'), [
                'title' => 'Invalid price service',
                'description' => 'A service with an invalid price.',
                'price' => '-1',
                'sort_order' => 1,
            ])
            ->assertSessionHasErrors('price');

        $this->assertDatabaseMissing('soft_services', ['title' => 'Invalid price service']);
    }

    private function fakePaymentProof(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'payment-proof.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jXioAAAAASUVORK5CYII='),
        );
    }
}
