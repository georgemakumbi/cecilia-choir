<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMembershipApplicationRequest;
use App\Services\MembershipNotificationService;
use App\Services\MembershipWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublicMembershipApplicationController extends Controller
{
    public function create(): View
    {
        return view('membership.create');
    }

    public function store(
        StoreMembershipApplicationRequest $request,
        MembershipWorkflowService $workflow,
        MembershipNotificationService $notifications,
    ): RedirectResponse {
        $application = $workflow->submit($request->validated());
        $notifications->applicationReceived($application);

        return redirect()->route('membership.received')
            ->with('application_number', $application->application_number);
    }

    public function received(): View
    {
        return view('membership.received');
    }
}
