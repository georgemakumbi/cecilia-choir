<?php

namespace Tests\Feature;

use App\Mail\MembershipNoticeMail;
use App\Models\InterviewAssessment;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MembershipGuardsAndCancellationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_duplicate_active_application_is_rejected_but_rejected_applicant_can_reapply(): void
    {
        Mail::fake();

        MembershipApplication::factory()->create([
            'email' => 'duplicate@example.com',
            'status' => 'under_review',
        ]);

        $payload = [
            'full_name' => 'Duplicate Applicant',
            'email' => 'DUPLICATE@example.com',
            'phone' => '+256700111222',
            'residential_address' => 'Kampala',
            'voice_section' => 'Alto',
            'reason_for_joining' => 'I love singing.',
            'privacy_consent' => '1',
        ];

        $this->from(route('membership.create'))
            ->post(route('membership.store'), $payload)
            ->assertRedirect(route('membership.create'))
            ->assertSessionHasErrors('email');

        $payload['email'] = 'reapply@example.com';
        MembershipApplication::factory()->create([
            'email' => 'reapply@example.com',
            'status' => 'rejected',
        ]);

        $this->post(route('membership.store'), $payload)
            ->assertRedirect(route('membership.received'));
    }

    public function test_shortlisted_application_with_scheduled_interview_cannot_return_to_under_review(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('Membership Manager');

        $application = MembershipApplication::factory()->create(['status' => 'shortlisted']);
        InterviewAssessment::factory()->create([
            'membership_application_id' => $application->id,
            'status' => 'scheduled',
            'scheduled_at' => now()->addDays(3),
        ]);

        $this->actingAs($manager)
            ->from(route('admin.membership-applications.show', $application))
            ->patch(route('admin.membership-applications.review', $application), ['status' => 'under_review'])
            ->assertRedirect(route('admin.membership-applications.show', $application))
            ->assertSessionHasErrors('status');

        $this->assertSame('shortlisted', $application->fresh()->status);
    }

    public function test_scheduled_interview_can_be_cancelled_and_notifies_applicant(): void
    {
        Mail::fake();
        $manager = User::factory()->create();
        $manager->assignRole('Membership Manager');

        $application = MembershipApplication::factory()->create(['status' => 'shortlisted']);
        $interview = InterviewAssessment::factory()->create([
            'membership_application_id' => $application->id,
            'status' => 'scheduled',
            'scheduled_at' => now()->addDays(4),
        ]);

        $this->actingAs($manager)
            ->post(route('admin.interviews.cancel', $interview), ['reason' => 'Venue unavailable'])
            ->assertRedirect(route('admin.membership-applications.show', $application));

        $interview->refresh();
        $this->assertSame('cancelled', $interview->status);
        $this->assertStringContainsString('Venue unavailable', (string) $interview->assessment_notes);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $manager->id,
            'action' => 'interview.cancelled',
            'auditable_id' => $interview->id,
        ]);

        Mail::assertSent(MembershipNoticeMail::class, fn (MembershipNoticeMail $mail): bool => str_contains($mail->subjectLine, 'cancelled'));
    }

    public function test_approval_allows_voice_placement_override_and_emails_member_number(): void
    {
        Mail::fake();
        $administrator = User::factory()->create();
        $administrator->assignRole('Choir Administrator');

        $application = MembershipApplication::factory()->create([
            'status' => 'shortlisted',
            'voice_section' => 'Not sure',
        ]);
        InterviewAssessment::factory()->create([
            'membership_application_id' => $application->id,
            'status' => 'completed',
            'outcome' => 'passed',
            'scheduled_at' => now()->subDays(2),
            'completed_at' => now()->subDay(),
        ]);

        $this->actingAs($administrator)
            ->post(route('admin.membership-applications.decide', $application), [
                'decision' => 'approved',
                'voice_section' => 'Soprano',
            ])
            ->assertRedirect(route('admin.membership-applications.show', $application));

        $member = Member::query()->where('membership_application_id', $application->id)->firstOrFail();
        $this->assertSame('Soprano', $member->voice_section);

        Mail::assertSent(
            MembershipNoticeMail::class,
            fn (MembershipNoticeMail $mail): bool => str_contains($mail->messageText, $member->member_number),
        );
    }
}
