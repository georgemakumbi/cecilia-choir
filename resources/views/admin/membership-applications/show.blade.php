@extends('layouts.admin')

@section('title', 'Application '.$membershipApplication->application_number)

@section('content')
    <div class="admin-page-heading">
        <div><p class="admin-label mb-2">{{ $membershipApplication->application_number }}</p><h1>{{ $membershipApplication->full_name }}</h1><p>Received {{ $membershipApplication->created_at->format('j F Y, g:i A') }}</p></div>
        <span class="admin-status status-{{ $membershipApplication->status }}">{{ str_replace('_', ' ', $membershipApplication->status) }}</span>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <section class="admin-card p-4 mb-4">
                <h2 class="admin-card-title mb-4">Applicant details</h2>
                <div class="row g-4">
                    <div class="col-md-6"><div class="admin-label">Email</div><p class="admin-value"><a href="mailto:{{ $membershipApplication->email }}">{{ $membershipApplication->email }}</a></p></div>
                    <div class="col-md-6"><div class="admin-label">Phone</div><p class="admin-value"><a href="tel:{{ $membershipApplication->phone }}">{{ $membershipApplication->phone }}</a></p></div>
                    <div class="col-md-4"><div class="admin-label">Preferred voice section</div><p class="admin-value">{{ $membershipApplication->voice_section }}</p></div>
                    <div class="col-md-4"><div class="admin-label">Gender</div><p class="admin-value">{{ $membershipApplication->gender ? str_replace('_', ' ', $membershipApplication->gender) : 'Not provided' }}</p></div>
                    <div class="col-md-4"><div class="admin-label">Date of birth</div><p class="admin-value">{{ $membershipApplication->date_of_birth?->format('j F Y') ?? 'Not provided' }}</p></div>
                    <div class="col-12"><div class="admin-label">Residential address</div><p class="admin-value">{{ $membershipApplication->residential_address }}</p></div>
                    <div class="col-md-6"><div class="admin-label">Previous choir experience</div><p class="admin-value">{{ $membershipApplication->previous_choir_experience ?: 'Not provided' }}</p></div>
                    <div class="col-md-6"><div class="admin-label">Musical skills</div><p class="admin-value">{{ $membershipApplication->musical_skills ?: 'Not provided' }}</p></div>
                    <div class="col-12"><div class="admin-label">Reason for joining</div><p class="admin-value mb-0">{{ $membershipApplication->reason_for_joining }}</p></div>
                </div>
            </section>

            <section class="admin-card p-4 mb-4">
                <h2 class="admin-card-title mb-3">Interview history</h2>
                @forelse ($membershipApplication->interviewAssessments->sortBy('id') as $interview)
                    @php($badgeClass = match (true) {
                        $interview->status === 'cancelled' || $interview->outcome === 'failed' => 'status-rejected',
                        $interview->outcome === 'passed' => 'status-approved',
                        $interview->outcome === 'deferred' => 'status-shortlisted',
                        default => 'status-'.$interview->status,
                    })
                    <article class="admin-history-item">
                        <div class="d-flex flex-wrap justify-content-between gap-2"><strong>{{ $interview->scheduled_at->format('j F Y, g:i A') }}</strong><span class="admin-status {{ $badgeClass }}">{{ str_replace('_', ' ', $interview->status) }} · {{ $interview->outcome }}</span></div>
                        <p class="mb-1 mt-2 text-secondary">{{ $interview->venue ?: 'Venue to be confirmed' }} @if ($interview->interviewer) · Interviewer: {{ $interview->interviewer->name }} @endif</p>
                        @if ($interview->rescheduled_from_id)<p class="small text-secondary mb-2">Rescheduled from interview #{{ $interview->rescheduled_from_id }}</p>@endif
                        @if ($interview->assessment_notes)<p class="mb-1"><span class="admin-label">Assessment</span><br>{{ $interview->assessment_notes }}</p>@endif
                        @if ($interview->recommendation)<p class="mb-0"><span class="admin-label">Recommendation</span><br>{{ $interview->recommendation }}</p>@endif
                        @if ($interview->status === 'scheduled' && auth()->user()->can('interviews.manage'))
                            <form class="admin-form-section mt-3" method="POST" action="{{ route('admin.interviews.assess', $interview) }}">
                                @csrf
                                <h2>Record interview assessment</h2>
                                <div class="row g-3">
                                    <div class="col-md-4"><label class="form-label" for="outcome-{{ $interview->id }}">Outcome</label><select class="form-select" id="outcome-{{ $interview->id }}" name="outcome" required><option value="">Choose outcome</option><option value="passed">Passed</option><option value="failed">Failed</option><option value="deferred">Deferred</option></select></div>
                                    <div class="col-12"><label class="form-label" for="assessment-{{ $interview->id }}">Assessment notes</label><textarea class="form-control" id="assessment-{{ $interview->id }}" name="assessment_notes" rows="3" maxlength="5000" required></textarea></div>
                                    <div class="col-12"><label class="form-label" for="recommendation-{{ $interview->id }}">Recommendation</label><textarea class="form-control" id="recommendation-{{ $interview->id }}" name="recommendation" rows="2" maxlength="5000" required></textarea></div>
                                    <div class="col-12"><button class="btn admin-primary" type="submit">Save assessment</button></div>
                                </div>
                            </form>
                            <form class="mt-2 d-flex flex-wrap gap-2 align-items-center" method="POST" action="{{ route('admin.interviews.cancel', $interview) }}" onsubmit="return confirm('Cancel this scheduled interview?');">
                                @csrf
                                <input class="form-control form-control-sm" style="max-width: 320px;" type="text" name="reason" maxlength="2000" placeholder="Cancellation reason (optional)">
                                <button class="btn btn-sm btn-outline-danger" type="submit">Cancel interview</button>
                            </form>
                        @endif
                    </article>
                @empty
                    <p class="text-secondary mb-0">No interview has been scheduled.</p>
                @endforelse
            </section>

            <section class="admin-card p-4">
                <h2 class="admin-card-title mb-3">Decision history</h2>
                @forelse ($membershipApplication->decisions->sortByDesc('decided_at') as $decision)
                    <article class="admin-history-item"><div class="d-flex flex-wrap justify-content-between gap-2"><strong class="text-capitalize">{{ $decision->decision }}</strong><span class="text-secondary small">{{ $decision->decided_at->format('j F Y, g:i A') }}</span></div><p class="text-secondary mb-0">{{ $decision->decider?->name ?? 'Administrator unavailable' }}@if ($decision->reason) · {{ $decision->reason }}@endif</p></article>
                @empty
                    <p class="text-secondary mb-0">No final decision has been recorded.</p>
                @endforelse
            </section>
        </div>

        <aside class="col-xl-5">
            @if (auth()->user()->can('review', $membershipApplication) && ! in_array($membershipApplication->status, ['approved', 'rejected'], true))
                <section class="admin-form-section mb-4">
                    <h2>Application review</h2>
                    <form method="POST" action="{{ route('admin.membership-applications.review', $membershipApplication) }}">
                        @csrf @method('PATCH')
                        <label class="form-label" for="review-status">Update status</label>
                        <select class="form-select mb-3" id="review-status" name="status" required><option value="under_review" @selected($membershipApplication->status === 'under_review')>Under review</option><option value="shortlisted" @selected($membershipApplication->status === 'shortlisted')>Shortlisted</option></select>
                        <button class="btn admin-primary" type="submit">Save review</button>
                    </form>
                </section>
            @endif

            @if (auth()->user()->can('interviews.manage') && $membershipApplication->status === 'shortlisted')
                @php($scheduledInterview = $membershipApplication->interviewAssessments->firstWhere('status', 'scheduled'))
                <section class="admin-form-section mb-4">
                    <h2>{{ $scheduledInterview ? 'Reschedule interview' : 'Schedule interview' }}</h2>
                    <form method="POST" action="{{ route('admin.membership-applications.interviews.store', $membershipApplication) }}">
                        @csrf
                        @if ($scheduledInterview)<input type="hidden" name="reschedule_from_id" value="{{ $scheduledInterview->id }}"><p class="small text-secondary">This creates a new interview record and preserves the previous date in the history.</p>@endif
                        <div class="mb-3"><label class="form-label" for="scheduled_at">Interview date and time</label><input class="form-control" id="scheduled_at" name="scheduled_at" type="datetime-local" min="{{ now()->addMinute()->format('Y-m-d\TH:i') }}" required></div>
                        <div class="mb-3"><label class="form-label" for="venue">Venue <span class="fw-normal">(optional)</span></label><input class="form-control" id="venue" name="venue" maxlength="255"></div>
                        <button class="btn admin-primary" type="submit">{{ $scheduledInterview ? 'Save new interview time' : 'Schedule interview' }}</button>
                    </form>
                </section>
            @endif

            @if (auth()->user()->can('applications.decide') && ! in_array($membershipApplication->status, ['approved', 'rejected'], true))
                @php($latestInterview = $membershipApplication->interviewAssessments->sortByDesc('id')->first())
                @php($canApprove = $membershipApplication->status === 'shortlisted' && $latestInterview?->status === 'completed' && $latestInterview->outcome === 'passed')
                <section class="admin-form-section mb-4">
                    <h2>Record a decision</h2>
                    <p class="small text-secondary">Approval requires a passed outcome on the latest interview. Rejections require a reason.</p>
                    <form method="POST" action="{{ route('admin.membership-applications.decide', $membershipApplication) }}">
                        @csrf
                        <div class="mb-3"><label class="form-label" for="decision">Decision</label><select class="form-select" id="decision" name="decision" required><option value="">Choose decision</option><option value="approved" @disabled(! $canApprove)>Approve application{{ $canApprove ? '' : ' (requires passed interview)' }}</option><option value="rejected">Reject application</option></select></div>
                        @if ($canApprove)
                            <div class="mb-3"><label class="form-label" for="voice_section">Assigned voice section <span class="fw-normal">(defaults to preference)</span></label><select class="form-select" id="voice_section" name="voice_section">@foreach (['Soprano', 'Alto', 'Tenor', 'Bass', 'Not sure'] as $section)<option value="{{ $section }}" @selected(old('voice_section', $membershipApplication->voice_section) === $section)>{{ $section }}</option>@endforeach</select></div>
                        @endif
                        <div class="mb-3"><label class="form-label" for="reason">Reason <span class="fw-normal">(required for rejection)</span></label><textarea class="form-control" id="reason" name="reason" rows="3" maxlength="5000"></textarea></div>
                        <button class="btn admin-primary" type="submit">Save decision</button>
                    </form>
                </section>
            @endif

            @if ($membershipApplication->member)
                <section class="admin-card p-4"><h2 class="admin-card-title mb-3">Member created</h2><p class="mb-2">{{ $membershipApplication->member->full_name }}</p><a href="{{ route('admin.members.show', $membershipApplication->member) }}">{{ $membershipApplication->member->member_number }}</a></section>
            @endif
        </aside>
    </div>
@endsection
