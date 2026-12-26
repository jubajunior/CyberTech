<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_profile_routes(): void
    {
        $this->get(route('profile.edit'))
            ->assertRedirect(route('login'));

        $this->put(route('profile.update'), [])
            ->assertRedirect(route('login'));

        $this->put(route('profile.password.update'), [])
            ->assertRedirect(route('login'));
    }

    public function test_customer_can_update_profile_without_changing_role_and_its_name_is_escaped(): void
    {
        $customer = User::factory()->create([
            'name' => 'Original Name',
            'email' => 'original@example.com',
        ]);
        $unsafeName = '<script>alert("xss")</script>';

        $this->actingAs($customer)
            ->put(route('profile.update'), [
                'name' => $unsafeName,
                'email' => 'updated@example.com',
                'role' => UserRole::SuperAdmin->value,
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('status', __('Profile information updated successfully.'));

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => $unsafeName,
            'email' => 'updated@example.com',
            'role' => UserRole::Customer->value,
        ]);

        $this->get(route('profile.edit'))
            ->assertOk()
            ->assertViewIs('profile.edit')
            ->assertSee(e($unsafeName), false)
            ->assertDontSee($unsafeName, false);
    }

    public function test_profile_update_rejects_an_email_used_by_another_user(): void
    {
        $customer = User::factory()->create([
            'name' => 'Original Name',
            'email' => 'original@example.com',
        ]);
        User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs($customer)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), [
                'name' => 'Changed Name',
                'email' => 'taken@example.com',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'Original Name',
            'email' => 'original@example.com',
        ]);
    }

    public function test_super_admin_can_manage_own_profile(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('data-dashboard-area="admin"', false)
            ->assertSee('href="'.route('profile.edit').'"', false);
    }

    public function test_customer_can_save_a_primary_delivery_address(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->put(route('profile.address.update'), [
                'phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Savar',
                'house_street' => 'House 10, Road 4',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('status', __('Delivery address updated successfully.'));

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'phone' => '01700000000',
            'division' => 'Dhaka',
            'district' => 'Dhaka',
            'area_name' => 'Savar',
            'house_street' => 'House 10, Road 4',
        ]);
    }

    public function test_customer_cannot_save_an_area_outside_the_selected_district(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->from(route('profile.edit'))
            ->put(route('profile.address.update'), [
                'phone' => '01700000000',
                'division' => 'Dhaka',
                'district' => 'Gazipur',
                'area_name' => 'Savar',
                'house_street' => 'House 10, Road 4',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('area_name');

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'phone' => null,
            'division' => null,
            'district' => null,
            'area_name' => null,
            'house_street' => null,
        ]);
    }

    public function test_password_update_requires_the_current_password(): void
    {
        $customer = User::factory()->create(['password' => 'OriginalPass123!']);

        $this->actingAs($customer)
            ->from(route('profile.edit'))
            ->put(route('profile.password.update'), [
                'current_password' => 'IncorrectPass123!',
                'password' => 'NewSecurePass123!',
                'password_confirmation' => 'NewSecurePass123!',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('OriginalPass123!', $customer->fresh()->password));
    }

    public function test_password_update_requires_confirmation(): void
    {
        $customer = User::factory()->create(['password' => 'OriginalPass123!']);

        $this->actingAs($customer)
            ->from(route('profile.edit'))
            ->put(route('profile.password.update'), [
                'current_password' => 'OriginalPass123!',
                'password' => 'NewSecurePass123!',
                'password_confirmation' => 'DifferentPass123!',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('OriginalPass123!', $customer->fresh()->password));
    }

    public function test_password_update_requires_at_least_eight_characters(): void
    {
        $customer = User::factory()->create(['password' => 'OriginalPass123!']);

        $this->actingAs($customer)
            ->from(route('profile.edit'))
            ->put(route('profile.password.update'), [
                'current_password' => 'OriginalPass123!',
                'password' => 'Short1!',
                'password_confirmation' => 'Short1!',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('OriginalPass123!', $customer->fresh()->password));
    }

    public function test_authenticated_user_can_update_password_after_current_password_is_confirmed(): void
    {
        $customer = User::factory()->create(['password' => 'OriginalPass123!']);

        $this->actingAs($customer)
            ->put(route('profile.password.update'), [
                'current_password' => 'OriginalPass123!',
                'password' => 'NewSecurePass123!',
                'password_confirmation' => 'NewSecurePass123!',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('status', __('Password updated successfully.'));

        $this->assertTrue(Hash::check('NewSecurePass123!', $customer->fresh()->password));
        $this->assertFalse(Hash::check('OriginalPass123!', $customer->fresh()->password));
    }
}
