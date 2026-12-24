<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_faq_page_uses_active_database_entries(): void
    {
        Faq::create([
            'question' => 'Dynamic question?',
            'answer' => 'Dynamic answer.',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        Faq::create([
            'question' => 'Hidden question?',
            'answer' => 'Hidden answer.',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $this->get(route('faq'))
            ->assertOk()
            ->assertSeeText('Dynamic question?')
            ->assertSeeText('Dynamic answer.')
            ->assertSee('data-faq-search', false)
            ->assertSee('data-faq-item', false)
            ->assertSee('data-faq-empty', false)
            ->assertDontSeeText('Hidden question?');
    }

    public function test_public_faq_page_keeps_bengali_translation_behavior(): void
    {
        $this->withSession(['locale' => 'bn'])
            ->get(route('faq'))
            ->assertOk()
            ->assertSeeText('কীভাবে অর্ডার করব?')
            ->assertDontSeeText('How do I place an order?');
    }

    public function test_super_admin_can_create_update_and_delete_faq(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->post(route('admin.faqs.store'), [
                'question' => 'What is delivery time?',
                'answer' => 'Delivery usually takes 2-5 days.',
                'sort_order' => 5,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.faqs.index'));

        $faq = Faq::where('question', 'What is delivery time?')->firstOrFail();

        $this->actingAs($superAdmin)
            ->put(route('admin.faqs.update', $faq), [
                'question' => 'How long is delivery?',
                'answer' => 'Delivery takes 3-5 days.',
                'sort_order' => 3,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.faqs.index'));

        $this->assertDatabaseHas('faqs', [
            'id' => $faq->id,
            'question' => 'How long is delivery?',
            'answer' => 'Delivery takes 3-5 days.',
            'sort_order' => 3,
        ]);

        $this->actingAs($superAdmin)
            ->delete(route('admin.faqs.destroy', $faq))
            ->assertRedirect(route('admin.faqs.index'));

        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);
    }
}
