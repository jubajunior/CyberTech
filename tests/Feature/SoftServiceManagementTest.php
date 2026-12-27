<?php

namespace Tests\Feature;

use App\Models\SoftService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SoftServiceManagementTest extends TestCase
{
    use RefreshDatabase;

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
            ->assertSeeText('Soft services')
            ->assertSee('<div data-soft-service-section>', false)
            ->assertSeeInOrder(['id="mobile-soft-services"', 'id="mobile-featured"'])
            ->assertSeeInOrder(['id="soft-services"', 'id="featured"'])
            ->assertSeeText('পেপস্টোর ডিজাইন')
            ->assertSeeText('ফেসবুক পেজ ভেরিফিকেশন')
            ->assertSeeText('ফেসবুক আইডি ভেরিফিকেশন')
            ->assertSeeText('অ্যাডভার্টাইজিং')
            ->assertSeeInOrder(['Alder design service', 'Cedar advertising service'])
            ->assertDontSeeText('Hidden service');
    }

    public function test_home_escapes_service_titles_and_descriptions(): void
    {
        SoftService::factory()->create([
            'title' => '<script>alert(1)</script>',
            'description' => '<img src=x onerror=alert(1)>',
            'sort_order' => 100,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    public function test_super_admin_can_create_update_hide_and_delete_services(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->get(route('admin.soft-services.index'))
            ->assertOk()
            ->assertSeeText('Soft services')
            ->assertSeeText('Add service');

        $this->post(route('admin.soft-services.store'), [
            'title' => 'Alder store design',
            'description' => 'Custom demo store design service.',
            'price' => '2500.00',
            'sort_order' => 20,
            'is_active' => '1',
        ])->assertRedirect(route('admin.soft-services.index'));

        $service = SoftService::where('title', 'Alder store design')->firstOrFail();
        $this->assertDatabaseHas('soft_services', [
            'id' => $service->id,
            'description' => 'Custom demo store design service.',
            'price' => '2500.00',
            'sort_order' => 20,
            'is_active' => true,
        ]);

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

        $this->delete(route('admin.soft-services.destroy', $service))
            ->assertRedirect(route('admin.soft-services.index'));

        $this->assertDatabaseMissing('soft_services', ['id' => $service->id]);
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
}
