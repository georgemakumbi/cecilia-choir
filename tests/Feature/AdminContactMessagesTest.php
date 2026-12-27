<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContactMessagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_unauthorized_role_cannot_access_contact_messages_inbox(): void
    {
        $mediaManager = User::factory()->create();
        $mediaManager->assignRole('Media Manager');

        $this->actingAs($mediaManager)
            ->get(route('admin.contact-messages.index'))
            ->assertForbidden();
    }

    public function test_administrator_can_filter_view_toggle_read_and_delete_contact_messages(): void
    {
        $administrator = User::factory()->create();
        $administrator->assignRole('Choir Administrator');

        $unread = ContactMessage::factory()->create([
            'full_name' => 'Grace Kato',
            'subject' => 'Booking enquiry',
            'read_at' => null,
        ]);
        ContactMessage::factory()->create([
            'full_name' => 'Samuel Okello',
            'subject' => 'Already handled',
            'read_at' => now(),
        ]);

        $this->actingAs($administrator)
            ->get(route('admin.contact-messages.index', ['status' => 'unread']))
            ->assertOk()
            ->assertSee('Booking enquiry')
            ->assertDontSee('Already handled');

        $this->get(route('admin.contact-messages.show', $unread))
            ->assertOk()
            ->assertSee('Grace Kato');

        $this->patch(route('admin.contact-messages.toggle-read', $unread))
            ->assertRedirect();

        $this->assertNotNull($unread->fresh()->read_at);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $administrator->id,
            'action' => 'contact_message.marked_read',
            'auditable_id' => $unread->id,
        ]);

        $this->patch(route('admin.contact-messages.toggle-read', $unread))
            ->assertRedirect();

        $this->assertNull($unread->fresh()->read_at);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $administrator->id,
            'action' => 'contact_message.marked_unread',
            'auditable_id' => $unread->id,
        ]);

        $this->delete(route('admin.contact-messages.destroy', $unread))
            ->assertRedirect(route('admin.contact-messages.index'));

        $this->assertDatabaseMissing('contact_messages', ['id' => $unread->id]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $administrator->id,
            'action' => 'contact_message.deleted',
            'auditable_id' => $unread->id,
        ]);
    }
}
