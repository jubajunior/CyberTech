<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestimonialManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_active_testimonials_in_order_and_escapes_their_content(): void
    {
        Testimonial::create([
            'name' => 'Alder Reviewer',
            'title' => 'Director',
            'organization' => 'Alder Labs',
            'image_url' => 'https://cdn.example.test/alder.jpg',
            'quote' => 'A trusted technology partner.',
            'sort_order' => 100,
            'is_active' => true,
        ]);
        Testimonial::create([
            'name' => '<script>alert(1)</script>',
            'title' => 'Founder',
            'organization' => 'Secure Company',
            'image_url' => 'https://cdn.example.test/secure.jpg',
            'quote' => '<img src=x onerror=alert(1)>',
            'sort_order' => 101,
            'is_active' => true,
        ]);
        Testimonial::create([
            'name' => 'Hidden Reviewer',
            'title' => 'Manager',
            'organization' => 'Hidden Company',
            'image_url' => 'https://cdn.example.test/hidden.jpg',
            'quote' => 'This testimonial should stay hidden.',
            'sort_order' => 102,
            'is_active' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['Alder Reviewer', '<script>alert(1)</script>'])
            ->assertSee('data-organization="Alder Labs"', false)
            ->assertSee('data-image="https://cdn.example.test/alder.jpg"', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSeeText('Hidden Reviewer');
    }

    public function test_super_admin_can_create_update_hide_and_delete_testimonials(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->get(route('admin.testimonials.index'))
            ->assertOk()
            ->assertSeeText('Testimonials')
            ->assertSeeText('Add testimonial');

        $this->post(route('admin.testimonials.store'), [
            'name' => 'Alder Reviewer',
            'title' => 'Director',
            'organization' => 'Alder Labs',
            'image_url' => 'https://cdn.example.test/alder.jpg',
            'quote' => 'A trusted technology partner.',
            'sort_order' => 20,
            'is_active' => '1',
        ])->assertRedirect(route('admin.testimonials.index'));

        $testimonial = Testimonial::where('name', 'Alder Reviewer')->firstOrFail();
        $this->assertDatabaseHas('testimonials', [
            'id' => $testimonial->id,
            'organization' => 'Alder Labs',
            'quote' => 'A trusted technology partner.',
            'sort_order' => 20,
            'is_active' => true,
        ]);

        $this->put(route('admin.testimonials.update', $testimonial), [
            'name' => 'Alder Labs CEO',
            'title' => 'Chief Executive Officer',
            'organization' => 'Alder Group',
            'image_url' => 'https://cdn.example.test/ceo.jpg',
            'quote' => 'CyberTech helped us grow.',
            'sort_order' => 3,
        ])->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseHas('testimonials', [
            'id' => $testimonial->id,
            'name' => 'Alder Labs CEO',
            'organization' => 'Alder Group',
            'image_url' => 'https://cdn.example.test/ceo.jpg',
            'quote' => 'CyberTech helped us grow.',
            'sort_order' => 3,
            'is_active' => false,
        ]);

        $this->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
    }

    public function test_guests_and_customers_cannot_manage_testimonials(): void
    {
        $this->get(route('admin.testimonials.index'))
            ->assertRedirect(route('login'));

        $customer = User::factory()->create();
        $this->actingAs($customer)
            ->post(route('admin.testimonials.store'), [
                'name' => 'Unauthorized Reviewer',
                'title' => 'Director',
                'organization' => 'Alder Labs',
                'image_url' => 'https://cdn.example.test/alder.jpg',
                'quote' => 'Unauthorized quote.',
                'sort_order' => 10,
                'is_active' => '1',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('testimonials', ['name' => 'Unauthorized Reviewer']);
    }

    public function test_testimonial_requires_a_valid_http_photo_url(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from(route('admin.testimonials.index'))
            ->post(route('admin.testimonials.store'), [
                'name' => 'Invalid Photo Reviewer',
                'title' => 'Director',
                'organization' => 'Alder Labs',
                'image_url' => 'javascript:alert(1)',
                'quote' => 'A quote.',
                'sort_order' => 10,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('image_url');

        $this->assertDatabaseMissing('testimonials', ['name' => 'Invalid Photo Reviewer']);
    }
}
