<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementAndSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_non_super_admin_cannot_manage_administrators_or_settings(): void
    {
        $choirAdmin = User::factory()->create();
        $choirAdmin->assignRole('Choir Administrator');

        $this->actingAs($choirAdmin)
            ->get(route('admin.administrators.index'))
            ->assertForbidden();

        $this->get(route('admin.settings.edit'))
            ->assertForbidden();
    }

    public function test_super_admin_can_create_edit_and_toggle_another_administrator(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Administrator');

        $this->actingAs($superAdmin)
            ->post(route('admin.administrators.store'), [
                'name' => 'Events Lead',
                'email' => 'EVENTS@example.com',
                'role' => 'Events Manager',
                'is_active' => '1',
                'password' => 'strong-password-123',
                'password_confirmation' => 'strong-password-123',
            ])
            ->assertRedirect(route('admin.administrators.index'));

        $created = User::query()->where('email', 'events@example.com')->firstOrFail();
        $this->assertTrue($created->hasRole('Events Manager'));
        $this->assertTrue($created->is_active);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $superAdmin->id,
            'action' => 'admin.created',
            'auditable_id' => $created->id,
        ]);

        $this->patch(route('admin.administrators.toggle-active', $created))
            ->assertRedirect();

        $this->assertFalse($created->fresh()->is_active);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $superAdmin->id,
            'action' => 'admin.deactivated',
            'auditable_id' => $created->id,
        ]);
    }

    public function test_super_admin_cannot_deactivate_self_or_remove_last_active_super_admin_role(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Administrator');

        $this->actingAs($superAdmin)
            ->from(route('admin.administrators.index'))
            ->patch(route('admin.administrators.toggle-active', $superAdmin))
            ->assertRedirect(route('admin.administrators.index'))
            ->assertSessionHasErrors('is_active');

        $this->from(route('admin.administrators.edit', $superAdmin))
            ->put(route('admin.administrators.update', $superAdmin), [
                'name' => $superAdmin->name,
                'email' => $superAdmin->email,
                'role' => 'Choir Administrator',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.administrators.edit', $superAdmin))
            ->assertSessionHasErrors('role');

        $this->assertTrue($superAdmin->fresh()->hasRole('Super Administrator'));
        $this->assertTrue($superAdmin->fresh()->is_active);
    }

    public function test_super_admin_can_update_site_settings_and_apply_them_to_config(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Administrator');

        $this->actingAs($superAdmin)
            ->put(route('admin.settings.update'), [
                'name' => 'St. Cecilia Cathedral Choir',
                'tagline' => 'Joyful song in Kampala.',
                'location' => 'Rubaga, Kampala',
                'mission' => 'Serve through choral music.',
                'vision' => 'Grow in harmony.',
                'values' => 'Faith, Harmony, Service',
                'email' => 'info@ceciliachoir.ug',
                'phone' => '+256700111333',
                'facebook_url' => 'https://facebook.com/ceciliachoir',
                'instagram_url' => '',
                'youtube_url' => '',
            ])
            ->assertRedirect();

        $this->assertSame('St. Cecilia Cathedral Choir', config('choir.name'));
        $this->assertSame(['Faith', 'Harmony', 'Service'], config('choir.values'));
        $this->assertDatabaseHas('settings', [
            'key' => 'choir.name',
            'value' => 'St. Cecilia Cathedral Choir',
            'is_public' => true,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $superAdmin->id,
            'action' => 'settings.updated',
        ]);
    }
}
