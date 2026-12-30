<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_pages_use_the_redesigned_auth_layout(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('data-auth-form', false)
            ->assertSee('data-password-toggle', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('data-password-strength', false)
            ->assertSee('data-password-confirm', false);
    }

    public function test_customer_registration_creates_customer_even_if_admin_role_is_requested(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Rafi Hasan',
            'email' => 'rafi@example.com',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'role' => UserRole::SuperAdmin->value,
        ])->assertRedirect(route('customer.dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'rafi@example.com',
            'role' => UserRole::Customer->value,
        ]);
    }

    public function test_authenticated_super_admin_cannot_register_another_account(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->post(route('register.store'), [
                'name' => 'Unexpected Account',
                'email' => 'unexpected@example.com',
                'password' => 'SecurePass123!',
                'password_confirmation' => 'SecurePass123!',
            ])
            ->assertRedirect(route('super-admin.dashboard'));

        $this->assertDatabaseMissing('users', ['email' => 'unexpected@example.com']);
        $this->assertAuthenticatedAs($superAdmin);
    }

    public function test_customer_login_redirects_to_customer_dashboard(): void
    {
        $customer = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'SecurePass123!',
        ]);

        $this->post(route('login.store'), [
            'email' => $customer->email,
            'password' => 'SecurePass123!',
        ])->assertRedirect(route('customer.dashboard'));

        $this->assertAuthenticatedAs($customer);
    }

    public function test_super_admin_login_redirects_to_super_admin_dashboard(): void
    {
        $superAdmin = User::factory()->superAdmin()->create([
            'email' => 'admin@example.com',
            'password' => 'SecurePass123!',
        ]);

        $this->post(route('login.store'), [
            'email' => $superAdmin->email,
            'password' => 'SecurePass123!',
        ])->assertRedirect(route('super-admin.dashboard'));

        $this->assertAuthenticatedAs($superAdmin);
    }

    public function test_invalid_login_does_not_authenticate_user(): void
    {
        User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'SecurePass123!',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'customer@example.com',
                'password' => 'incorrect',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_invalidates_authenticated_session(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_https_proxy_uses_same_origin_asset_urls(): void
    {
        $this->withHeader('X-Forwarded-Proto', 'https')
            ->get(route('login'))
            ->assertOk()
            ->assertSee('href="/build/assets/', false)
            ->assertDontSee('href="https://localhost:8000/build/assets/', false)
            ->assertSee('src="/img/cybertech-01.png"', false);
    }
}
