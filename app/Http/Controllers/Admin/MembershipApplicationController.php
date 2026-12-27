<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DecideMembershipApplicationRequest;
use App\Http\Requests\ReviewMembershipApplicationRequest;
use App\Models\MembershipApplication;
use App\Services\MembershipNotificationService;
use App\Services\MembershipWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MembershipApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', MembershipApplication::class);

        $status = $request->query('status');
        $search = trim((string) $request->query('search', ''));
        $validStatuses = ['pending', 'under_review', 'shortlisted', 'approved', 'rejected'];

        $applications = MembershipApplication::query()
            ->withCount(['interviewAssessments', 'decisions'])
            ->when(in_array($status, $validStatuses, true), fn ($query) => $query->where('status', $status))
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('application_number', 'like', '%'.$search.'%')
                    ->orWhere('full_name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            }))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.membership-applications.index', [
            'applications' => $applications,
            'statuses' => $validStatuses,
            'selectedStatus' => in_array($status, $validStatuses, true) ? $status : '',
            'search' => $search,
        ]);
    }

    public function show(MembershipApplication $membershipApplication): View
    {
        $this->authorize('view', $membershipApplication);
        $membershipApplication->load(['interviewAssessments.interviewer', 'decisions.decider', 'member']);

        return view('admin.membership-applications.show', compact('membershipApplication'));
    }

    public function review(
        ReviewMembershipApplicationRequest $request,
        MembershipApplication $membershipApplication,
        MembershipWorkflowService $workflow,
        MembershipNotificationService $notifications,
    ): RedirectResponse {
        $this->authorize('review', $membershipApplication);
        $application = $workflow->review($request->user(), $membershipApplication, $request->validated('status'));
        $notifications->applicationReviewed($application);

        return redirect()->route('admin.membership-applications.show', $membershipApplication)
            ->with('status', 'Application review status updated.');
    }

    public function decide(
        DecideMembershipApplicationRequest $request,
        MembershipApplication $membershipApplication,
        MembershipWorkflowService $workflow,
        MembershipNotificationService $notifications,
    ): RedirectResponse {
        $this->authorize('decide', $membershipApplication);
        $application = $workflow->decide(
            $request->user(),
            $membershipApplication,
            $request->validated('decision'),
            $request->validated('reason'),
            $request->validated('voice_section'),
        );
        $application->load('member');
        $notifications->applicationDecided($application);

        return redirect()->route('admin.membership-applications.show', $membershipApplication)
            ->with('status', 'Application decision recorded.');
    }
}
