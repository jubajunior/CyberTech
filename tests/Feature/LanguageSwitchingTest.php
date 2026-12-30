<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageSwitchingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_english_by_default(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSeeText('Sign in to your account')
            ->assertSee('lang="en" dir="ltr"', false);
    }

    public function test_english_home_translation_keys_render_english(): void
    {
        app()->setLocale('en');

        $this->assertSame('New arrivals', __('নতুন এসেছে'));
        $this->assertSame('New arrivals', __('নতুন অ্যারাইভাল'));
        $this->assertSame('All products', __('সব প্রোডাক্ট'));
        $this->assertSame('Gaming setup', __('Gaming setup'));
        $this->assertSame('Premium laptop setup', __('Premium laptop setup'));
        $this->assertSame('No image', __('No image'));
    }

    public function test_english_home_does_not_render_bengali_text(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get(route('home'))
            ->assertOk()
            ->assertSeeText('New collection 2026')
            ->assertSeeText('Your next tech')
            ->assertSeeText('Start shopping')
            ->assertDontSeeText('নতুন কালেকশন ২০২৬')
            ->assertDontSeeText('আপনার পরের টেক')
            ->assertDontSeeText('কেনাকাটা শুরু করুন');
    }

    public function test_bengali_selection_persists_across_requests(): void
    {
        $this->from(route('register'))
            ->post(route('language.update'), [
                'locale' => 'bn',
                'return_route' => 'register',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHas('locale', 'bn');

        $this->get(route('register'))
            ->assertOk()
            ->assertSeeText('নতুন অ্যাকাউন্ট তৈরি করুন')
            ->assertSee('lang="bn" dir="ltr"', false);
    }

    public function test_arabic_selection_renders_right_to_left_content(): void
    {
        $this->from(route('login'))
            ->post(route('language.update'), [
                'locale' => 'ar',
                'return_route' => 'login',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('locale', 'ar');

        $this->get(route('login'))
            ->assertOk()
            ->assertSeeText('سجّل الدخول إلى حسابك')
            ->assertSee('lang="ar" dir="rtl"', false);
    }

    public function test_bengali_selection_stays_on_the_current_public_page(): void
    {
        $this->from(route('about'))
            ->post(route('language.update'), [
                'locale' => 'bn',
                'return_route' => 'about',
                'return_url' => route('about'),
            ])
            ->assertRedirect(route('about'))
            ->assertSessionHas('locale', 'bn');

        $this->get(route('about'))
            ->assertOk()
            ->assertSeeText('CyberTech সম্পর্কে')
            ->assertSee('lang="bn" dir="ltr"', false);
    }

    public function test_english_selection_stays_on_the_digital_services_page(): void
    {
        $this->withSession(['locale' => 'bn'])
            ->post(route('language.update'), [
                'locale' => 'en',
                'return_route' => 'digital-services.index',
                'return_url' => route('digital-services.index'),
            ])
            ->assertRedirect(route('digital-services.index'))
            ->assertSessionHas('locale', 'en');

        $this->get(route('digital-services.index'))
            ->assertOk()
            ->assertSee('lang="en" dir="ltr"', false)
            ->assertSeeText('Digital Services')
            ->assertDontSeeText('ডিজিটাল সার্ভিস');
    }

    public function test_unsupported_locale_is_rejected_without_changing_preference(): void
    {
        $this->withSession(['locale' => 'bn'])
            ->from(route('login'))
            ->post(route('language.update'), [
                'locale' => 'fr',
                'return_route' => 'login',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('locale')
            ->assertSessionHas('locale', 'bn');
    }

    public function test_external_return_route_is_rejected(): void
    {
        $this->from(route('login'))
            ->post(route('language.update'), [
                'locale' => 'ar',
                'return_route' => 'https://example.com',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('return_route')
            ->assertSessionMissing('locale');
    }

    public function test_external_return_url_is_rejected(): void
    {
        $this->from(route('login'))
            ->post(route('language.update'), [
                'locale' => 'ar',
                'return_route' => 'login',
                'return_url' => 'https://example.com/login',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('return_url')
            ->assertSessionMissing('locale');
    }
}
