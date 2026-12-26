<?php

namespace Tests\Feature;

use App\Models\InterviewAssessment;
use App\Models\MembershipApplication;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_public_submission_creates_a_pending_application_and_audit_record(): void
    {
        $this->post(route('membership.store'), [
            'full_name' => 'Amina Nambasa',
            'email' => 'AMINA@example.com',
            'phone' => '+256700123456',
            'gender' => 'female',
            'date_of_birth' => '1998-04-12',
            'residential_address' => 'Kampala, Uganda',
            'voice_section' => 'Alto',
            'previous_choir_experience' => 'Three years in a parish choir.',
            'musical_skills' => 'Reading music and alto singing.',
            'reason_for_joining' => 'I would like to sing with the choir.',
            'privacy_consent' => '1',
        ])
            ->assertRedirect(route('membership.received'))
            ->assertSessionHas('application_number');

        $application = MembershipApplication::query()->firstOrFail();

        $this->assertSame('pending', $application->status);
        $this->assertSame('amina@example.com', $application->email);
        $this->assertNotEmpty($application->application_number);
        $this->assertNotNull($application->privacy_consented_at);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'membership_application.submitted',
            'auditable_id' => $application->id,
        ]);
    }

    public function test_rescheduling_preserves_the_previous_interview_record(): void
    {
        $application = MembershipApplication::factory()->create(['status' => 'shortlisted']);
        $manager = User::factory()->create();
        $manager->assignRole('Membership Manager');

        $this->actingAs($manager)
            ->post(route('admin.membership-applications.interviews.store', $application), [
                'scheduled_at' => now()->addDays(5)->format('Y-m-d H:i:s'),
                'venue' => 'Choir rehearsal room',
            ])
            ->assertRedirect(route('admin.membership-applications.show', $application));

        $firstInterview = InterviewAssessment::query()->firstOrFail();

        $this->post(route('admin.membership-applications.interviews.store', $application), [
            'scheduled_at' => now()->addDays(8)->format('Y-m-d H:i:s'),
            'venue' => 'Parish meeting room',
            'reschedule_from_id' => $firstInterview->id,
        ])->assertRedirect(route('admin.membership-applications.show', $application));

        $this->assertDatabaseCount('interview_assessments', 2);
        $this->assertDatabaseHas('interview_assessments', [
            'id' => $firstInterview->id,
            'status' => 'rescheduled',
        ]);
        $this->assertDatabaseHas('interview_assessments', [
            'membership_application_id' => $application->id,
            'rescheduled_from_id' => $firstInterview->id,
            'status' => 'scheduled',
        ]);
    }

    public function test_approval_is_rejected_when_the_latest_interview_did_not_pass(): void
    {
        $application = MembershipApplication::factory()->create(['status' => 'shortlisted']);
        InterviewAssessment::factory()->create([
            'membership_application_id' => $application->id,
            'status' => 'completed',
            'outcome' => 'passed',
            'scheduled_at' => now()->subDays(4),
            'completed_at' => now()->subDays(3),
        ]);
        InterviewAssessment::factory()->create([
            'membership_application_id' => $application->id,
            'status' => 'completed',
            'outcome' => 'failed',
            'scheduled_at' => now()->subDays(2),
            'completed_at' => now()->subDay(),
        ]);
        $administrator = User::factory()->create();
        $administrator->assignRole('Choir Administrator');

        $this->actingAs($administrator)
            ->from(route('admin.membership-applications.show', $application))
            ->post(route('admin.membership-applications.decide', $application), ['decision' => 'approved'])
            ->assertRedirect(route('admin.membership-applications.show', $application))
            ->assertSessionHasErrors('decision');

        $this->assertSame('shortlisted', $application->fresh()->status);
        $this->assertDatabaseCount('members', 0);
        $this->assertDatabaseCount('membership_application_decisions', 0);
    }

    public function test_approval_creates_one_member_and_a_decision_record(): void
    {
        $application = MembershipApplication::factory()->create(['status' => 'shortlisted']);
        InterviewAssessment::factory()->create([
            'membership_application_id' => $application->id,
            'status' => 'completed',
            'outcome' => 'passed',
            'scheduled_at' => now()->subDays(2),
            'completed_at' => now()->subDay(),
        ]);
        $administrator = User::factory()->create();
        $administrator->assignRole('Choir Administrator');

        $this->actingAs($administrator)
            ->post(route('admin.membership-applications.decide', $application), ['decision' => 'approved'])
            ->assertRedirect(route('admin.membership-applications.show', $application));

        $this->assertSame('approved', $application->fresh()->status);
        $this->assertDatabaseCount('members', 1);
        $this->assertDatabaseHas('members', [
            'membership_application_id' => $application->id,
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('membership_application_decisions', [
            'membership_application_id' => $application->id,
            'decision' => 'approved',
            'decided_by' => $administrator->id,
        ]);

        $this->from(route('admin.membership-applications.show', $application))
            ->post(route('admin.membership-applications.decide', $application), ['decision' => 'approved'])
            ->assertSessionHasErrors('decision');

        $this->assertDatabaseCount('members', 1);
        $this->assertDatabaseCount('membership_application_decisions', 1);
    }

    public function test_membership_manager_cannot_make_a_final_decision(): void
    {
        $application = MembershipApplication::factory()->create(['status' => 'shortlisted']);
        $manager = User::factory()->create();
        $manager->assignRole('Membership Manager');

        $this->actingAs($manager)
            ->post(route('admin.membership-applications.decide', $application), [
                'decision' => 'rejected',
                'reason' => 'Not selected.',
            ])
            ->assertForbidden();

        $this->assertSame('shortlisted', $application->fresh()->status);
        $this->assertDatabaseCount('membership_application_decisions', 0);
    }

    public function test_rejection_is_recorded_in_decision_history_and_audit_log(): void
    {
        $application = MembershipApplication::factory()->create(['status' => 'under_review']);
        $administrator = User::factory()->create();
        $administrator->assignRole('Choir Administrator');

        $this->actingAs($administrator)
            ->post(route('admin.membership-applications.decide', $application), [
                'decision' => 'rejected',
                'reason' => 'The application did not meet the choir requirements.',
            ])
            ->assertRedirect(route('admin.membership-applications.show', $application));

        $this->assertSame('rejected', $application->fresh()->status);
        $this->assertDatabaseHas('membership_application_decisions', [
            'membership_application_id' => $application->id,
            'decision' => 'rejected',
            'reason' => 'The application did not meet the choir requirements.',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'membership_application.decided',
            'auditable_id' => $application->id,
        ]);
        $this->assertDatabaseCount('members', 0);
    }
}
