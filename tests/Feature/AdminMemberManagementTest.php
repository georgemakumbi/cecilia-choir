<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMemberManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_manager_can_create_legacy_member_without_application(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('Membership Manager');

        $this->actingAs($manager)
            ->post(route('admin.members.store'), [
                'full_name' => 'Peter Ssemwogerere',
                'email' => 'PETER@example.com',
                'phone' => '+256700999111',
                'voice_section' => 'Bass',
                'joined_at' => now()->subYears(2)->toDateString(),
                'status' => 'active',
            ])
            ->assertRedirect();

        $member = Member::query()->firstOrFail();

        $this->assertNull($member->membership_application_id);
        $this->assertSame('peter@example.com', $member->email);
        $this->assertSame('Bass', $member->voice_section);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $manager->id,
            'action' => 'member.created',
            'auditable_id' => $member->id,
        ]);

        $this->get(route('admin.members.show', $member))
            ->assertOk()
            ->assertSee('Added directly by an administrator');
    }

    public function test_manager_can_edit_voice_section_change_status_filter_and_archive_member(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('Membership Manager');

        $member = Member::factory()->create([
            'voice_section' => 'Not sure',
            'status' => 'active',
        ]);
        Member::factory()->create([
            'full_name' => 'Soprano Member',
            'voice_section' => 'Soprano',
            'status' => 'active',
        ]);

        $this->actingAs($manager)
            ->put(route('admin.members.update', $member), [
                'full_name' => $member->full_name,
                'email' => $member->email,
                'phone' => $member->phone,
                'voice_section' => 'Tenor',
                'joined_at' => $member->joined_at->toDateString(),
                'status' => 'suspended',
            ])
            ->assertRedirect(route('admin.members.show', $member));

        $member->refresh();
        $this->assertSame('Tenor', $member->voice_section);
        $this->assertSame('suspended', $member->status);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $manager->id,
            'action' => 'member.status_changed',
            'auditable_id' => $member->id,
        ]);

        $this->get(route('admin.members.index', ['voice_section' => 'Tenor']))
            ->assertOk()
            ->assertSee($member->member_number)
            ->assertDontSee('Soprano Member');

        $this->delete(route('admin.members.destroy', $member))
            ->assertRedirect(route('admin.members.index'));

        $this->assertSoftDeleted('members', ['id' => $member->id]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $manager->id,
            'action' => 'member.deleted',
            'auditable_id' => $member->id,
        ]);
    }

    public function test_role_without_members_manage_cannot_modify_members(): void
    {
        $viewer = User::factory()->create();
        $viewer->givePermissionTo(['dashboard.view', 'members.view']);
        $viewer->assignRole('Media Manager');

        $this->actingAs($viewer)
            ->get(route('admin.members.create'))
            ->assertForbidden();
    }
}
