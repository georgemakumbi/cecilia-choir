<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogAndReportsEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_audit_log_filters_by_actor_and_date_and_displays_changes(): void
    {
        $superAdmin = User::factory()->create(['name' => 'Alice Admin']);
        $superAdmin->assignRole('Super Administrator');
        $otherAdmin = User::factory()->create(['name' => 'Bob Editor']);
        $otherAdmin->assignRole('Events Manager');

        AuditLog::factory()->create([
            'actor_id' => $superAdmin->id,
            'action' => 'member.status_changed',
            'old_values' => ['status' => 'active'],
            'new_values' => ['status' => 'suspended'],
            'created_at' => now()->subDays(2),
        ]);
        AuditLog::factory()->create([
            'actor_id' => $otherAdmin->id,
            'action' => 'content.created',
            'created_at' => now()->subDays(20),
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.audit.index', [
                'actor_id' => $superAdmin->id,
                'date_from' => now()->subDays(5)->toDateString(),
                'date_to' => now()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('member.status_changed')
            ->assertSee('suspended')
            ->assertDontSee('content.created');
    }

    public function test_reports_page_renders_filtered_csv_export_forms(): void
    {
        $administrator = User::factory()->create();
        $administrator->assignRole('Choir Administrator');

        $this->actingAs($administrator)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Filter members export by status')
            ->assertSee('Filter applications export by status');
    }
}
