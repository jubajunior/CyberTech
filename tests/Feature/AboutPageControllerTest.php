<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_renders_default_content_in_the_selected_language(): void
    {
        $response = $this->withSession(['locale' => 'bn'])->get(route('about'));

        $response
            ->assertOk()
            ->assertSeeText('CyberTech সম্পর্কে')
            ->assertSeeText('আমাদের লক্ষ্য')
            ->assertSee('lang="bn" dir="ltr"', false);
    }

    public function test_super_admin_can_open_the_translated_about_page_editor(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->get(route('admin.about.edit'))
            ->assertOk()
            ->assertSeeText('About page')
            ->assertSee('name="translations[title][en]"', false)
            ->assertSee('name="translations[title][bn]"', false)
            ->assertSee('name="translations[title][ar]"', false);
    }

    public function test_super_admin_can_update_translated_about_page_content(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $translations = SiteSetting::aboutPageDefaults();
        $translations['title']['bn'] = 'প্রযুক্তির নতুন গল্প';

        $response = $this->actingAs($superAdmin)->put(route('admin.about.update'), [
            'translations' => $translations,
        ]);

        $response
            ->assertRedirect(route('admin.about.edit'))
            ->assertSessionHas('status', 'About page updated.');

        $this->assertSame(
            'প্রযুক্তির নতুন গল্প',
            SiteSetting::current()->aboutText('title', 'bn'),
        );

        $this->withSession(['locale' => 'bn'])
            ->get(route('about'))
            ->assertOk()
            ->assertSeeText('প্রযুক্তির নতুন গল্প');
    }

    public function test_about_page_update_rejects_missing_translations_without_saving(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from(route('admin.about.edit'))
            ->put(route('admin.about.update'), [
                'translations' => [
                    'title' => ['en' => 'Only English'],
                ],
            ])
            ->assertRedirect(route('admin.about.edit'))
            ->assertSessionHasErrors(['translations.eyebrow', 'translations.title.bn']);

        $this->assertDatabaseCount('site_settings', 0);
    }

    public function test_about_page_update_rejects_unexpected_translation_fields(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $translations = SiteSetting::aboutPageDefaults();
        $translations['is_active'] = ['en' => '0', 'bn' => '0', 'ar' => '0'];

        $this->actingAs($superAdmin)
            ->from(route('admin.about.edit'))
            ->put(route('admin.about.update'), [
                'translations' => $translations,
            ])
            ->assertRedirect(route('admin.about.edit'))
            ->assertSessionHasErrors('translations');

        $this->assertDatabaseCount('site_settings', 0);
    }

    public function test_guest_is_redirected_to_login_from_about_page_editor(): void
    {
        $this->get(route('admin.about.edit'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_cannot_update_about_page_content(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->put(route('admin.about.update'), [
                'translations' => SiteSetting::aboutPageDefaults(),
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('site_settings', 0);
    }

    public function test_about_page_escapes_admin_edited_html(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $translations = SiteSetting::aboutPageDefaults();
        $translations['title']['en'] = '<script>alert(1)</script>';

        $this->actingAs($superAdmin)->put(route('admin.about.update'), [
            'translations' => $translations,
        ])->assertRedirect(route('admin.about.edit'));

        $this->withSession(['locale' => 'en'])
            ->get(route('about'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
