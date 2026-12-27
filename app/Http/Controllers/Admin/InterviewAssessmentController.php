<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssessInterviewRequest;
use App\Http\Requests\ScheduleMembershipInterviewRequest;
use App\Models\InterviewAssessment;
use App\Models\MembershipApplication;
use App\Services\MembershipNotificationService;
use App\Services\MembershipWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InterviewAssessmentController extends Controller
{
    public function store(
        ScheduleMembershipInterviewRequest $request,
        MembershipApplication $membershipApplication,
        MembershipWorkflowService $workflow,
        MembershipNotificationService $notifications,
    ): RedirectResponse {
        $this->authorize('scheduleInterview', $membershipApplication);
        $data = $request->validated();
        $interview = $workflow->scheduleInterview(
            $request->user(),
            $membershipApplication,
            $data['scheduled_at'],
            $data['venue'] ?? null,
            isset($data['reschedule_from_id']) ? (int) $data['reschedule_from_id'] : null,
        );
        $notifications->interviewScheduled(
            $membershipApplication,
            $interview->scheduled_at->toDateTimeString(),
            $interview->venue,
            isset($data['reschedule_from_id']),
        );

        return redirect()->route('admin.membership-applications.show', $membershipApplication)
            ->with('status', 'Interview scheduled.');
    }

    public function assess(
        AssessInterviewRequest $request,
        InterviewAssessment $interviewAssessment,
        MembershipWorkflowService $workflow,
    ): RedirectResponse {
        $this->authorize('assess', $interviewAssessment);
        $interview = $workflow->assessInterview($request->user(), $interviewAssessment, $request->validated());

        return redirect()->route('admin.membership-applications.show', $interview->membership_application_id)
            ->with('status', 'Interview assessment recorded.');
    }

    public function cancel(
        Request $request,
        InterviewAssessment $interviewAssessment,
        MembershipWorkflowService $workflow,
        MembershipNotificationService $notifications,
    ): RedirectResponse {
        $this->authorize('cancel', $interviewAssessment);
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:2000'],
        ]);
        $interview = $workflow->cancelInterview($request->user(), $interviewAssessment, $data['reason'] ?? null);
        $application = $interview->membershipApplication;
        if ($application) {
            $notifications->interviewCancelled($application, $interview->scheduled_at->toDateTimeString(), $data['reason'] ?? null);
        }

        return redirect()->route('admin.membership-applications.show', $interview->membership_application_id)
            ->with('status', 'Interview cancelled.');
    }
}
