<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_dashboard_redirects_guests_to_sign_in(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_administrator_can_sign_in_and_open_the_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'media@example.com',
            'password' => 'correct-horse-battery-staple',
        ]);
        $user->assignRole('Media Manager');

        $this->post(route('admin.login.store'), [
            'email' => 'media@example.com',
            'password' => 'correct-horse-battery-staple',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_an_account_without_an_administrator_role_cannot_sign_in(): void
    {
        User::factory()->create([
            'email' => 'unassigned@example.com',
            'password' => 'correct-horse-battery-staple',
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'unassigned@example.com',
                'password' => 'correct-horse-battery-staple',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_administrator_cannot_sign_in(): void
    {
        $user = User::factory()->create([
            'email' => 'inactive@example.com',
            'password' => 'correct-horse-battery-staple',
            'is_active' => false,
        ]);
        $user->assignRole('Choir Administrator');

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'inactive@example.com',
                'password' => 'correct-horse-battery-staple',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_deactivated_administrator_session_is_revoked(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Choir Administrator');
        $this->actingAs($user);

        $user->update(['is_active' => false]);

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_role_without_dashboard_permission_is_denied(): void
    {
        Role::findByName('Media Manager', 'web')->syncPermissions(['music.manage']);
        $user = User::factory()->create();
        $user->assignRole('Media Manager');
        $user->givePermissionTo('music.manage');

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_administrator_can_sign_out(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Events Manager');

        $this->actingAs($user)
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}
