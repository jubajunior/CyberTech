<?php

namespace Tests\Feature;

use App\Models\CustomerStory;
use App\Models\User;
use Database\Seeders\CustomerStoryDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerStoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_publish_a_post_with_youtube_and_google_photos_links(): void
    {
        Storage::fake('public');
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->post(route('admin.customer-stories.store'), [
                'title' => 'Alder family and their new laptop',
                'customer_name' => 'Alder Family',
                'product_name' => 'CyberBook Pro',
                'product_url' => 'https://example.com/products/cyberbook-pro',
                'body' => 'They picked up a laptop for work and study.',
                'sort_order' => 1,
                'is_active' => '1',
                'media_links' => "https://youtu.be/aqz-KE-bpKQ\nhttps://photos.app.goo.gl/AbCdEf123456789",
            ])
            ->assertRedirect(route('admin.customer-stories.index'))
            ->assertSessionHas('status');

        $story = CustomerStory::query()->where('slug', 'alder-family-and-their-new-laptop')->firstOrFail();
        $this->assertDatabaseHas('customer_stories', [
            'id' => $story->id,
            'customer_name' => 'Alder Family',
            'product_name' => 'CyberBook Pro',
            'product_url' => 'https://example.com/products/cyberbook-pro',
            'is_active' => true,
        ]);
        $this->assertDatabaseCount('customer_story_media', 2);
        $this->assertDatabaseHas('customer_story_media', [
            'customer_story_id' => $story->id,
            'media_type' => 'video',
            'media_url' => 'https://youtu.be/aqz-KE-bpKQ',
            'file_path' => null,
        ]);
        $this->assertDatabaseHas('customer_story_media', [
            'customer_story_id' => $story->id,
            'media_type' => 'image',
            'media_url' => 'https://photos.app.goo.gl/AbCdEf123456789',
            'file_path' => null,
        ]);
        $this->assertCount(0, Storage::disk('public')->allFiles('customer-stories'));

        $this->get(route('customer-stories.index'))
            ->assertOk()
            ->assertSeeText('News')
            ->assertDontSeeText('Customer stories')
            ->assertSeeText('Alder family and their new laptop')
            ->assertDontSeeText('CyberBook Pro')
            ->assertDontSeeText('They picked up a laptop for work and study.')
            ->assertSee('href="'.route('customer-stories.show', $story).'"', false)
            ->assertSee('https://img.youtube.com/vi/aqz-KE-bpKQ/hqdefault.jpg', false)
            ->assertSeeText('Google Photos link')
            ->assertSee('data-story-carousel', false)
            ->assertSee('data-story-prev', false)
            ->assertSee('data-story-next', false);

        $this->get(route('customer-stories.show', $story))
            ->assertOk()
            ->assertSeeText('All news')
            ->assertSeeText('They picked up a laptop for work and study.')
            ->assertDontSeeText('Alder Family')
            ->assertSee('https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ', false)
            ->assertSee('<iframe', false)
            ->assertSee('data-story-prev', false)
            ->assertSee('data-story-next', false)
            ->assertSee('href="https://photos.app.goo.gl/AbCdEf123456789"', false)
            ->assertSeeText('Open shared photos')
            ->assertSee('href="https://example.com/products/cyberbook-pro"', false)
            ->assertSee('target="_blank" rel="noopener noreferrer"', false)
            ->assertSeeText('View product');
    }

    public function test_customer_story_with_one_media_item_does_not_show_carousel_controls(): void
    {
        $story = CustomerStory::factory()->create([
            'title' => 'Single media story',
            'slug' => 'single-media-story',
        ]);
        $story->media()->create([
            'media_url' => 'https://youtu.be/aqz-KE-bpKQ',
            'media_type' => 'video',
            'sort_order' => 0,
        ]);

        $this->get(route('customer-stories.index'))
            ->assertOk()
            ->assertSeeText('Single media story')
            ->assertDontSee('data-story-prev', false)
            ->assertDontSee('data-story-next', false);
    }

    public function test_public_news_shows_nine_posts_per_page_with_next_page_navigation(): void
    {
        foreach (range(1, 10) as $number) {
            CustomerStory::factory()->create([
                'title' => sprintf('Pagination news %02d', $number),
                'slug' => sprintf('pagination-news-%02d', $number),
                'sort_order' => 0,
            ]);
        }

        $this->get(route('customer-stories.index'))
            ->assertOk()
            ->assertSeeText('Pagination news 10')
            ->assertSeeText('Pagination news 02')
            ->assertDontSeeText('Pagination news 01')
            ->assertSee('page=2', false);

        $this->get(route('customer-stories.index', ['page' => 2]))
            ->assertOk()
            ->assertSeeText('Pagination news 01')
            ->assertDontSeeText('Pagination news 02');
    }

    public function test_hidden_customer_story_is_not_visible_on_public_pages(): void
    {
        $story = CustomerStory::factory()->create([
            'title' => 'Hidden customer post',
            'slug' => 'hidden-customer-post',
            'is_active' => false,
        ]);

        $this->get(route('customer-stories.index'))
            ->assertOk()
            ->assertDontSeeText('Hidden customer post');

        $this->get(route('customer-stories.show', $story))
            ->assertNotFound();
    }

    public function test_super_admin_can_update_post_details_and_remove_selected_media(): void
    {
        Storage::fake('public');
        $story = CustomerStory::factory()->create([
            'title' => 'Laptop delivery',
            'slug' => 'laptop-delivery',
        ]);
        Storage::disk('public')->put('customer-stories/old.png', 'old media');
        Storage::disk('public')->put('customer-stories/keep.png', 'keep media');
        $remove = $story->media()->create([
            'file_path' => 'customer-stories/old.png',
            'media_type' => 'image',
            'sort_order' => 0,
        ]);
        $keep = $story->media()->create([
            'file_path' => 'customer-stories/keep.png',
            'media_type' => 'image',
            'sort_order' => 1,
        ]);
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->put(route('admin.customer-stories.update', $story), [
                'title' => 'Updated laptop delivery',
                'customer_name' => 'Mina Rahman',
                'product_name' => 'CyberBook Pro',
                'product_url' => 'https://example.com/products/cyberbook-pro',
                'body' => 'The customer shared an updated story.',
                'sort_order' => 2,
                'is_active' => '1',
                'remove_media_ids' => [$remove->id],
                'media_links' => 'https://youtu.be/aqz-KE-bpKQ',
            ])
            ->assertRedirect(route('admin.customer-stories.index'));

        $this->assertDatabaseHas('customer_stories', [
            'id' => $story->id,
            'title' => 'Updated laptop delivery',
            'slug' => 'updated-laptop-delivery',
            'customer_name' => 'Mina Rahman',
            'product_url' => 'https://example.com/products/cyberbook-pro',
        ]);
        $this->assertDatabaseMissing('customer_story_media', ['id' => $remove->id]);
        $this->assertDatabaseHas('customer_story_media', ['id' => $keep->id]);
        $this->assertDatabaseHas('customer_story_media', [
            'customer_story_id' => $story->id,
            'media_url' => 'https://youtu.be/aqz-KE-bpKQ',
            'media_type' => 'video',
            'file_path' => null,
        ]);
        Storage::disk('public')->assertMissing('customer-stories/old.png');
        Storage::disk('public')->assertExists('customer-stories/keep.png');
    }

    public function test_customer_cannot_manage_customer_story_posts(): void
    {
        $this->get(route('admin.customer-stories.index'))
            ->assertRedirect(route('login'));

        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->post(route('admin.customer-stories.store'), [])
            ->assertForbidden();

        $this->assertDatabaseCount('customer_stories', 0);
    }

    public function test_public_story_content_is_escaped(): void
    {
        $story = CustomerStory::factory()->create([
            'title' => '<script>alert(1)</script>',
            'slug' => 'unsafe-customer-story',
            'body' => '<img src=x onerror=alert(1)>',
            'is_active' => true,
        ]);

        $this->get(route('customer-stories.show', $story))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    public function test_new_customer_post_requires_at_least_one_media_link(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from(route('admin.customer-stories.index'))
            ->post(route('admin.customer-stories.store'), [
                'title' => 'A customer post',
                'body' => 'A customer story.',
                'sort_order' => 0,
                'media_links' => '',
            ])
            ->assertRedirect(route('admin.customer-stories.index'))
            ->assertSessionHasErrors(['media_links', 'media_urls']);

        $this->assertDatabaseCount('customer_stories', 0);
    }

    public function test_super_admin_cannot_save_a_customer_story_with_a_non_http_product_url(): void
    {
        Storage::fake('public');
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from(route('admin.customer-stories.index'))
            ->post(route('admin.customer-stories.store'), [
                'title' => 'A customer post',
                'product_url' => 'javascript:alert(1)',
                'body' => 'A customer story.',
                'sort_order' => 0,
                'media_links' => 'https://youtu.be/aqz-KE-bpKQ',
            ])
            ->assertRedirect(route('admin.customer-stories.index'))
            ->assertSessionHasErrors('product_url');

        $this->assertDatabaseCount('customer_stories', 0);
    }

    public function test_super_admin_cannot_save_media_links_from_unsupported_hosts(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from(route('admin.customer-stories.index'))
            ->post(route('admin.customer-stories.store'), [
                'title' => 'A customer post',
                'body' => 'A customer story.',
                'sort_order' => 0,
                'media_links' => "https://example.com/customer-photo.jpg\nhttps://youtube.com/watch?v=short",
            ])
            ->assertRedirect(route('admin.customer-stories.index'))
            ->assertSessionHasErrors(['media_urls.0', 'media_urls.1']);

        $this->assertDatabaseCount('customer_stories', 0);
    }

    public function test_super_admin_cannot_upload_media_files_to_customer_stories(): void
    {
        Storage::fake('public');
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->get(route('admin.customer-stories.index'))
            ->assertOk()
            ->assertSeeText('News')
            ->assertDontSeeText('Customer stories')
            ->assertSee('name="media_links"', false)
            ->assertDontSee('type="file"', false);

        $this->actingAs($superAdmin)
            ->from(route('admin.customer-stories.index'))
            ->post(route('admin.customer-stories.store'), [
                'title' => 'A customer post',
                'body' => 'A customer story.',
                'sort_order' => 0,
                'media' => [$this->fakeImage('customer.png')],
            ])
            ->assertRedirect(route('admin.customer-stories.index'))
            ->assertSessionHasErrors('media');

        $this->assertDatabaseCount('customer_stories', 0);
        $this->assertCount(0, Storage::disk('public')->allFiles('customer-stories'));
    }

    public function test_demo_customer_story_seeder_does_not_store_images_and_cleans_up_legacy_demo_art(): void
    {
        Storage::fake('public');

        $this->seed(CustomerStoryDemoSeeder::class);

        $this->assertDatabaseCount('customer_stories', 10);
        $this->assertDatabaseCount('customer_story_media', 0);
        $this->assertDatabaseHas('customer_stories', [
            'slug' => 'demo-customer-story-01',
            'is_active' => true,
        ]);
        $demoStory = CustomerStory::query()->where('slug', 'demo-customer-story-01')->firstOrFail();
        $this->get(route('customer-stories.show', $demoStory))
            ->assertOk()
            ->assertSeeText('No shared photos or videos have been added to this demo story yet.');

        $legacyDemoImage = 'customer-stories/demo/demo-customer-story-01.svg';
        Storage::disk('public')->put($legacyDemoImage, 'legacy demo art');
        $demoStory->media()->create([
            'file_path' => $legacyDemoImage,
            'media_type' => 'image',
            'sort_order' => 0,
        ]);
        $this->seed(CustomerStoryDemoSeeder::class);

        $this->assertDatabaseCount('customer_stories', 10);
        $this->assertDatabaseCount('customer_story_media', 0);
        Storage::disk('public')->assertMissing($legacyDemoImage);
    }

    private function fakeImage(string $filename): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $filename,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jXioAAAAASUVORK5CYII='),
        );
    }
}
