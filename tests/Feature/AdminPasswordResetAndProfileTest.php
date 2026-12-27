<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AdminPasswordResetAndProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_active_admin_can_request_and_complete_password_reset(): void
    {
        Notification::fake();

        $admin = User::factory()->create([
            'email' => 'reset@example.com',
            'is_active' => true,
        ]);
        $admin->assignRole('Media Manager');

        $this->post(route('admin.password.email'), ['email' => 'reset@example.com'])
            ->assertRedirect()
            ->assertSessionHas('status');

        Notification::assertSentTo($admin, ResetPassword::class);

        $token = Password::broker()->createToken($admin);

        $this->post(route('admin.password.update'), [
            'token' => $token,
            'email' => 'reset@example.com',
            'password' => 'brand-new-strong-password',
            'password_confirmation' => 'brand-new-strong-password',
        ])->assertRedirect(route('admin.login'));

        $this->assertTrue(Hash::check('brand-new-strong-password', $admin->fresh()->password));
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'admin.password_reset_completed',
        ]);
    }

    public function test_inactive_admin_does_not_receive_reset_email_and_cannot_reset(): void
    {
        Notification::fake();

        $inactive = User::factory()->create([
            'email' => 'inactive@example.com',
            'is_active' => false,
        ]);
        $inactive->assignRole('Media Manager');

        $this->post(route('admin.password.email'), ['email' => 'inactive@example.com'])
            ->assertRedirect()
            ->assertSessionHas('status');

        Notification::assertNothingSent();

        $token = Password::broker()->createToken($inactive);

        $this->post(route('admin.password.update'), [
            'token' => $token,
            'email' => 'inactive@example.com',
            'password' => 'brand-new-strong-password',
            'password_confirmation' => 'brand-new-strong-password',
        ])->assertSessionHasErrors('email');
    }

    public function test_signed_in_admin_can_update_profile_and_change_password(): void
    {
        $admin = User::factory()->create([
            'password' => 'initial-strong-password',
        ]);
        $admin->assignRole('Events Manager');

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => 'Updated Name',
                'email' => 'updated@example.com',
            ])
            ->assertRedirect();

        $this->assertSame('Updated Name', $admin->fresh()->name);
        $this->assertSame('updated@example.com', $admin->fresh()->email);

        $this->put(route('admin.profile.password'), [
            'current_password' => 'wrong-password',
            'password' => 'another-strong-password',
            'password_confirmation' => 'another-strong-password',
        ])->assertSessionHasErrors('current_password');

        $this->put(route('admin.profile.password'), [
            'current_password' => 'initial-strong-password',
            'password' => 'another-strong-password',
            'password_confirmation' => 'another-strong-password',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('another-strong-password', $admin->fresh()->password));
    }
}
