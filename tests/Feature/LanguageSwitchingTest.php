<?php

namespace Tests\Feature;

use Tests\TestCase;

class LanguageSwitchingTest extends TestCase
{
    public function test_guest_sees_english_by_default(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSeeText('Sign in to your account')
            ->assertSee('lang="en" dir="ltr"', false);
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
}
