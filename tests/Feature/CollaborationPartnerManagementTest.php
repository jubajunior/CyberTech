<?php

namespace Tests\Feature;

use App\Models\CollaborationPartner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CollaborationPartnerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_active_collaborators_in_order_and_escapes_their_content(): void
    {
        CollaborationPartner::create([
            'name' => 'Alder Partner',
            'category' => 'Research',
            'mark' => 'A',
            'logo_url' => 'https://cdn.example.test/alder.svg',
            'color' => 'blue',
            'sort_order' => 20,
            'is_active' => true,
        ]);
        CollaborationPartner::create([
            'name' => '<script>alert(1)</script>',
            'category' => 'Security',
            'mark' => 'S',
            'color' => 'rose',
            'sort_order' => 21,
            'is_active' => true,
        ]);
        CollaborationPartner::create([
            'name' => 'Hidden Partner',
            'category' => 'Hidden',
            'mark' => 'H',
            'color' => 'slate',
            'sort_order' => 22,
            'is_active' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['Alder Partner', '<script>alert(1)</script>'])
            ->assertSee('data-partner-category="Research"', false)
            ->assertSee('src="https://cdn.example.test/alder.svg"', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSeeText('Hidden Partner');
    }

    public function test_super_admin_can_create_update_and_delete_collaborators(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->get(route('admin.collaborators.index'))
            ->assertOk()
            ->assertSeeText('Collaborators')
            ->assertSeeText('Add collaborator');

        $this->post(route('admin.collaborators.store'), [
            'name' => 'Alder Research',
            'category' => 'Research',
            'mark' => 'AR',
            'color' => 'indigo',
            'sort_order' => 25,
            'is_active' => '1',
        ])->assertRedirect(route('admin.collaborators.index'));

        $collaborator = CollaborationPartner::where('name', 'Alder Research')->firstOrFail();
        $this->assertDatabaseHas('collaboration_partners', [
            'id' => $collaborator->id,
            'category' => 'Research',
            'mark' => 'AR',
            'color' => 'indigo',
            'sort_order' => 25,
            'is_active' => true,
        ]);

        $this->put(route('admin.collaborators.update', $collaborator), [
            'name' => 'Alder Labs',
            'category' => 'Technology',
            'mark' => 'AL',
            'logo_url' => 'https://example.com/alder.png',
            'color' => 'cyan',
            'sort_order' => 2,
        ])->assertRedirect(route('admin.collaborators.index'));

        $this->assertDatabaseHas('collaboration_partners', [
            'id' => $collaborator->id,
            'name' => 'Alder Labs',
            'category' => 'Technology',
            'logo_url' => 'https://example.com/alder.png',
            'color' => 'cyan',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $this->delete(route('admin.collaborators.destroy', $collaborator))
            ->assertRedirect(route('admin.collaborators.index'));

        $this->assertDatabaseMissing('collaboration_partners', ['id' => $collaborator->id]);
    }

    public function test_non_admin_cannot_manage_collaborators(): void
    {
        $this->get(route('admin.collaborators.index'))
            ->assertRedirect(route('login'));

        $customer = User::factory()->create();
        $this->actingAs($customer)
            ->post(route('admin.collaborators.store'), [
                'name' => 'Unauthorized Partner',
                'category' => 'Research',
                'mark' => 'U',
                'color' => 'violet',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('collaboration_partners', ['name' => 'Unauthorized Partner']);
    }

    public function test_collaborator_rejects_non_http_logo_urls(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from(route('admin.collaborators.index'))
            ->post(route('admin.collaborators.store'), [
                'name' => 'Unsafe Logo',
                'category' => 'Research',
                'mark' => 'U',
                'logo_url' => 'javascript:alert(1)',
                'color' => 'red-600',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors(['logo_url', 'color']);

        $this->assertDatabaseMissing('collaboration_partners', ['name' => 'Unsafe Logo']);
    }
}
