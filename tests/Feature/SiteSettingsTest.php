<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_update_contact_links(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->put(route('admin.settings.update'), [
                'whatsapp_number' => '+8801700000000',
                'telegram_username' => '@cybertech',
                'support_email' => 'support@example.com',
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('status', 'Contact links updated.');

        $this->assertDatabaseHas('site_settings', [
            'id' => 1,
            'whatsapp_number' => '+8801700000000',
            'telegram_username' => '@cybertech',
            'support_email' => 'support@example.com',
        ]);
    }

    public function test_contact_page_uses_dynamic_whatsapp_and_telegram_links(): void
    {
        SiteSetting::current()->update([
            'whatsapp_number' => '+8801700000000',
            'telegram_username' => '@cybertech',
            'support_email' => 'support@example.com',
        ]);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('href="https://wa.me/8801700000000"', false)
            ->assertSee('href="https://t.me/cybertech"', false)
            ->assertSee('href="mailto:support@example.com"', false)
            ->assertSeeText('Chat on WhatsApp')
            ->assertSeeText('Chat on Telegram');
    }

    public function test_invalid_contact_links_are_rejected(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'whatsapp_number' => 'not-a-number',
                'telegram_username' => 'bad username',
                'support_email' => 'invalid-email',
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors(['whatsapp_number', 'telegram_username', 'support_email']);

        $this->assertDatabaseCount('site_settings', 0);
    }
}
