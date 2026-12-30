<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_customer_dashboard(): void
    {
        $this->get(route('customer.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_guest_is_redirected_to_login_from_super_admin_dashboard(): void
    {
        $this->get(route('super-admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_can_view_customer_dashboard(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertViewIs('dashboards.customer')
            ->assertSeeText('Recent orders')
            ->assertSee('src="/img/cybertech-01.png"', false);
    }

    public function test_customer_dashboard_uses_mobile_store_navigation(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('data-mobile-dashboard-navigation="true"', false)
            ->assertSee('data-mobile-store-menu', false)
            ->assertSee('data-mobile-nav', false)
            ->assertSee('data-mobile-store-menu-link', false);
    }

    public function test_customer_cannot_view_super_admin_dashboard(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('super-admin.dashboard'))
            ->assertForbidden();
    }

    public function test_super_admin_can_view_super_admin_dashboard(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->get(route('super-admin.dashboard'))
            ->assertOk()
            ->assertViewIs('dashboards.super-admin')
            ->assertSeeText('Store overview')
            ->assertSee('src="/img/cybertech-01.png"', false);
    }

    public function test_super_admin_navigation_links_to_every_management_page(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $response = $this->actingAs($superAdmin)->get(route('super-admin.dashboard'));

        $response->assertOk();

        foreach ([
            'admin.orders.index',
            'admin.payment-methods.index',
            'admin.coupons.index',
            'admin.reviews.index',
            'admin.support.index',
            'admin.newsletters.index',
            'admin.settings.edit',
            'admin.about.edit',
            'admin.faqs.index',
            'admin.collaborators.index',
            'admin.soft-services.index',
            'admin.testimonials.index',
            'admin.customer-stories.index',
            'admin.home-hero.index',
            'admin.categories.index',
            'admin.products.index',
            'admin.reports.index',
            'profile.edit',
        ] as $routeName) {
            $response->assertSee('href="'.route($routeName).'"', false);
        }

        $response
            ->assertSeeInOrder([
                'href="'.route('super-admin.dashboard').'#overview"',
                'href="'.route('admin.orders.index').'"',
                'href="'.route('admin.payment-methods.index').'"',
                'href="'.route('super-admin.dashboard').'#inventory"',
                'href="'.route('admin.categories.index').'"',
                'href="'.route('admin.products.index').'"',
                'href="'.route('admin.reports.index').'"',
                'href="'.route('admin.collaborators.index').'"',
                'href="'.route('admin.soft-services.index').'"',
                'href="'.route('admin.coupons.index').'"',
                'href="'.route('admin.faqs.index').'"',
                'href="'.route('admin.home-hero.index').'"',
                'href="'.route('admin.newsletters.index').'"',
                'href="'.route('admin.reviews.index').'"',
                'href="'.route('admin.settings.edit').'"',
                'href="'.route('admin.about.edit').'"',
                'href="'.route('admin.support.index').'"',
                'href="'.route('admin.testimonials.index').'"',
                'href="'.route('admin.customer-stories.index').'"',
                'href="'.route('profile.edit').'"',
            ])
            ->assertSee('data-mobile-dashboard-navigation="true"', false)
            ->assertSee('data-mobile-menu-drawer', false)
            ->assertSee('data-mobile-dashboard-menu-link', false)
            ->assertDontSee('data-mobile-nav', false)
            ->assertDontSee('data-product-search', false)
            ->assertDontSee('href="'.route('cart.index').'"', false);
    }

    public function test_super_admin_dashboard_uses_arabic_and_right_to_left_direction(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->withSession(['locale' => 'ar'])
            ->actingAs($superAdmin)
            ->get(route('super-admin.dashboard'))
            ->assertOk()
            ->assertSeeText('نظرة عامة على المتجر')
            ->assertSee('lang="ar" dir="rtl"', false);
    }

    public function test_super_admin_cannot_view_customer_dashboard(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->get(route('customer.dashboard'))
            ->assertForbidden();
    }

    public function test_customer_name_is_escaped_in_dashboard_html(): void
    {
        $customer = User::factory()->create([
            'name' => '<script>alert("xss")</script>',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("xss")</script>', false);
    }
}
