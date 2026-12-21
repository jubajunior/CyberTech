<?php

namespace Tests\Feature\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateSuperAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_console_command_creates_a_super_admin_with_a_hashed_password(): void
    {
        $this->artisan('app:create-super-admin', ['email' => 'admin@example.com'])
            ->expectsQuestion('Super admin name', 'CyberTech Admin')
            ->expectsQuestion(
                'Password (minimum 12 characters with upper, lower, number, and symbol)',
                'AdminPass123!Secure',
            )
            ->expectsQuestion('Confirm password', 'AdminPass123!Secure')
            ->expectsOutput('Super admin account created for admin@example.com.')
            ->assertExitCode(0);

        $superAdmin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame(UserRole::SuperAdmin, $superAdmin->role);
        $this->assertTrue(Hash::check('AdminPass123!Secure', $superAdmin->password));
    }
}
