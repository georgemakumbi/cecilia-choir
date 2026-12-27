<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\InterviewAssessment;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\MembershipApplicationDecision;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MembershipWorkflowService
{
    /** @param array<string, mixed> $attributes */
    public function submit(array $attributes): MembershipApplication
    {
        unset($attributes['privacy_consent']);
        $attributes['email'] = Str::lower(trim((string) $attributes['email']));

        return DB::transaction(function () use ($attributes): MembershipApplication {
            $activeApplicationExists = MembershipApplication::query()
                ->where('email', $attributes['email'])
                ->whereIn('status', ['pending', 'under_review', 'shortlisted'])
                ->exists();

            if ($activeApplicationExists) {
                throw ValidationException::withMessages([
                    'email' => 'An active membership application already exists for this email address.',
                ]);
            }

            $application = MembershipApplication::query()->create([
                ...$attributes,
                'application_number' => $this->newApplicationNumber(),
                'privacy_consented_at' => now(),
                'status' => 'pending',
            ]);

            $this->recordAudit(null, 'membership_application.submitted', $application, [], [
                'application_number' => $application->application_number,
                'status' => $application->status,
            ]);

            return $application;
        });
    }

    public function review(User $actor, MembershipApplication $application, string $status): MembershipApplication
    {
        Gate::forUser($actor)->authorize('review', $application);

        return DB::transaction(function () use ($actor, $application, $status): MembershipApplication {
            $application = MembershipApplication::query()->lockForUpdate()->findOrFail($application->id);
            $this->ensureOpen($application);

            if ($application->status === 'shortlisted' && $status === 'under_review') {
                $hasActiveOrCompletedInterview = InterviewAssessment::query()
                    ->where('membership_application_id', $application->id)
                    ->whereIn('status', ['scheduled', 'completed'])
                    ->exists();

                if ($hasActiveOrCompletedInterview) {
                    throw ValidationException::withMessages([
                        'status' => 'A shortlisted application with a scheduled or completed interview cannot be returned to under review.',
                    ]);
                }
            }

            $previousStatus = $application->status;
            $application->update(['status' => $status]);

            $this->recordAudit($actor, 'membership_application.reviewed', $application,
                ['status' => $previousStatus], ['status' => $status]);

            return $application->refresh();
        });
    }

    public function scheduleInterview(
        User $actor,
        MembershipApplication $application,
        string $scheduledAt,
        ?string $venue,
        ?int $rescheduleFromId = null,
    ): InterviewAssessment {
        Gate::forUser($actor)->authorize('scheduleInterview', $application);

        return DB::transaction(function () use ($actor, $application, $scheduledAt, $venue, $rescheduleFromId): InterviewAssessment {
            $application = MembershipApplication::query()->lockForUpdate()->findOrFail($application->id);
            $this->ensureOpen($application);

            if ($application->status !== 'shortlisted') {
                throw ValidationException::withMessages([
                    'scheduled_at' => 'Shortlist the application before scheduling an interview.',
                ]);
            }

            $previousInterview = null;

            if ($rescheduleFromId !== null) {
                $previousInterview = InterviewAssessment::query()
                    ->where('membership_application_id', $application->id)
                    ->lockForUpdate()
                    ->findOrFail($rescheduleFromId);

                if ($previousInterview->status !== 'scheduled') {
                    throw ValidationException::withMessages([
                        'reschedule_from_id' => 'Only a scheduled interview can be rescheduled.',
                    ]);
                }

                $anotherScheduledInterviewExists = InterviewAssessment::query()
                    ->where('membership_application_id', $application->id)
                    ->where('status', 'scheduled')
                    ->whereKeyNot($previousInterview->id)
                    ->exists();

                if ($anotherScheduledInterviewExists) {
                    throw ValidationException::withMessages([
                        'reschedule_from_id' => 'Resolve the other scheduled interview before rescheduling this one.',
                    ]);
                }

                $previousInterview->update(['status' => 'rescheduled']);
            } elseif (InterviewAssessment::query()
                ->where('membership_application_id', $application->id)
                ->where('status', 'scheduled')
                ->exists()) {
                throw ValidationException::withMessages([
                    'scheduled_at' => 'Reschedule the existing interview instead of creating another one.',
                ]);
            }

            $interview = $application->interviewAssessments()->create([
                'interviewer_id' => $actor->id,
                'rescheduled_from_id' => $previousInterview?->id,
                'scheduled_at' => $scheduledAt,
                'venue' => $venue,
                'status' => 'scheduled',
                'outcome' => 'pending',
            ]);

            $this->recordAudit(
                $actor,
                $previousInterview ? 'interview.rescheduled' : 'interview.scheduled',
                $interview,
                ['rescheduled_from_id' => $previousInterview?->id],
                ['scheduled_at' => $interview->scheduled_at->toIso8601String(), 'status' => 'scheduled'],
            );

            return $interview;
        });
    }

    /** @param array{outcome: string, assessment_notes: string, recommendation: string} $assessment */
    public function assessInterview(
        User $actor,
        InterviewAssessment $interview,
        array $assessment,
    ): InterviewAssessment {
        Gate::forUser($actor)->authorize('assess', $interview);

        return DB::transaction(function () use ($actor, $interview, $assessment): InterviewAssessment {
            $application = MembershipApplication::query()->lockForUpdate()->findOrFail($interview->membership_application_id);
            $this->ensureOpen($application);
            $interview = InterviewAssessment::query()->lockForUpdate()->findOrFail($interview->id);

            if ($interview->status !== 'scheduled') {
                throw ValidationException::withMessages([
                    'outcome' => 'Only a scheduled interview can receive an assessment.',
                ]);
            }

            $previousOutcome = $interview->outcome;
            $interview->update([
                ...$assessment,
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $this->recordAudit($actor, 'interview.assessed', $interview,
                ['outcome' => $previousOutcome], ['outcome' => $interview->outcome, 'status' => $interview->status]);

            return $interview->refresh();
        });
    }

    public function cancelInterview(
        User $actor,
        InterviewAssessment $interview,
        ?string $reason = null,
    ): InterviewAssessment {
        Gate::forUser($actor)->authorize('cancel', $interview);

        return DB::transaction(function () use ($actor, $interview, $reason): InterviewAssessment {
            $application = MembershipApplication::query()->lockForUpdate()->findOrFail($interview->membership_application_id);
            $this->ensureOpen($application);
            $interview = InterviewAssessment::query()->lockForUpdate()->findOrFail($interview->id);

            if ($interview->status !== 'scheduled') {
                throw ValidationException::withMessages([
                    'interview' => 'Only a scheduled interview can be cancelled.',
                ]);
            }

            $notes = trim((string) $reason) !== ''
                ? trim('Cancelled: '.trim((string) $reason).($interview->assessment_notes ? "\n".$interview->assessment_notes : ''))
                : $interview->assessment_notes;

            $interview->update([
                'status' => 'cancelled',
                'assessment_notes' => $notes,
            ]);

            $this->recordAudit($actor, 'interview.cancelled', $interview,
                ['status' => 'scheduled'], ['status' => 'cancelled', 'reason' => $reason]);

            return $interview->refresh();
        });
    }

    public function decide(
        User $actor,
        MembershipApplication $application,
        string $decision,
        ?string $reason,
        ?string $voiceSection = null,
    ): MembershipApplication {
        Gate::forUser($actor)->authorize('decide', $application);

        return DB::transaction(function () use ($actor, $application, $decision, $reason, $voiceSection): MembershipApplication {
            $application = MembershipApplication::query()->lockForUpdate()->findOrFail($application->id);

            if (in_array($application->status, ['approved', 'rejected'], true)) {
                throw ValidationException::withMessages([
                    'decision' => 'This application already has a final decision.',
                ]);
            }

            if ($decision === 'approved') {
                if ($application->status !== 'shortlisted') {
                    throw ValidationException::withMessages([
                        'decision' => 'Only a shortlisted application can be approved.',
                    ]);
                }

                $latestAssessment = InterviewAssessment::query()
                    ->where('membership_application_id', $application->id)
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->first();

                if ($latestAssessment?->status !== 'completed' || $latestAssessment->outcome !== 'passed') {
                    throw ValidationException::withMessages([
                        'decision' => 'Approval requires a passed assessment from the latest interview.',
                    ]);
                }

                if ($application->member()->exists()) {
                    throw ValidationException::withMessages([
                        'decision' => 'A member record already exists for this application.',
                    ]);
                }

                $member = Member::query()->create([
                    'membership_application_id' => $application->id,
                    'member_number' => $this->newMemberNumber(),
                    'full_name' => $application->full_name,
                    'email' => $application->email,
                    'phone' => $application->phone,
                    'gender' => $application->gender,
                    'date_of_birth' => $application->date_of_birth,
                    'residential_address' => $application->residential_address,
                    'voice_section' => filled($voiceSection) ? $voiceSection : $application->voice_section,
                    'joined_at' => today(),
                    'status' => 'active',
                ]);

                $this->recordAudit($actor, 'member.created', $member, [], [
                    'member_number' => $member->member_number,
                    'status' => $member->status,
                ]);
            } elseif ($application->status === 'pending') {
                throw ValidationException::withMessages([
                    'decision' => 'Review the application before recording a rejection.',
                ]);
            }

            $previousStatus = $application->status;
            $application->update(['status' => $decision]);

            MembershipApplicationDecision::query()->create([
                'membership_application_id' => $application->id,
                'decided_by' => $actor->id,
                'decision' => $decision,
                'reason' => $reason,
                'decided_at' => now(),
            ]);

            $this->recordAudit($actor, 'membership_application.decided', $application,
                ['status' => $previousStatus], ['status' => $decision, 'decision' => $decision]);

            return $application->refresh();
        });
    }

    private function ensureOpen(MembershipApplication $application): void
    {
        if (in_array($application->status, ['approved', 'rejected'], true)) {
            throw ValidationException::withMessages([
                'application' => 'A final application cannot be changed.',
            ]);
        }
    }

    private function newApplicationNumber(): string
    {
        do {
            $number = 'SCC-APP-'.Str::upper(Str::random(12));
        } while (MembershipApplication::query()->where('application_number', $number)->exists());

        return $number;
    }

    private function newMemberNumber(): string
    {
        do {
            $number = 'SCC-'.now()->format('Y').'-'.Str::upper(Str::random(10));
        } while (Member::withTrashed()->where('member_number', $number)->exists());

        return $number;
    }

    /** @param array<string, mixed> $oldValues @param array<string, mixed> $newValues */
    private function recordAudit(
        ?User $actor,
        string $action,
        Model $auditable,
        array $oldValues,
        array $newValues,
    ): void {
        AuditLog::query()->create([
            'actor_id' => $actor?->id,
            'action' => $action,
            'description' => $action,
            'auditable_type' => $auditable::class,
            'auditable_id' => $auditable->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 2000),
        ]);
    }
}
