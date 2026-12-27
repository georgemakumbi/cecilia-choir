@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="admin-page-heading"><div><p class="admin-label mb-2">Administration</p><h1>Choir dashboard</h1><p>Your workspace for St. Cecilia Choir.</p></div></div>
    @if (auth()->user()->can('reports.view'))<p><a href="{{ route('admin.reports.index') }}">Open membership and content reports</a></p>@endif

    <div class="row g-3 mb-4">
        @if ($activeMembers !== null)<div class="col-6 col-xl-3"><article class="admin-card admin-stat"><span>Active members</span><strong>{{ number_format($activeMembers) }}</strong><a class="small" href="{{ route('admin.members.index') }}">View members</a></article></div>@endif
        @if ($pendingApplications !== null)<div class="col-6 col-xl-3"><article class="admin-card admin-stat"><span>Applications in progress</span><strong>{{ number_format($pendingApplications) }}</strong><a class="small" href="{{ route('admin.membership-applications.index') }}">Review applications</a></article></div>@endif
        @if ($approvedApplications !== null)<div class="col-6 col-xl-3"><article class="admin-card admin-stat"><span>Approved applications</span><strong>{{ number_format($approvedApplications) }}</strong></article></div>@endif
        @if ($rejectedApplications !== null)<div class="col-6 col-xl-3"><article class="admin-card admin-stat"><span>Rejected applications</span><strong>{{ number_format($rejectedApplications) }}</strong></article></div>@endif
        @if ($unreadMessages !== null)<div class="col-6 col-xl-3"><article class="admin-card admin-stat"><span>Unread messages</span><strong>{{ number_format($unreadMessages) }}</strong><a class="small" href="{{ route('admin.contact-messages.index', ['status' => 'unread']) }}">Open inbox</a></article></div>@endif
        <div class="col-6 col-xl-3"><article class="admin-card admin-stat"><span>Songs and albums</span><strong>{{ number_format($totalSongs) }} / {{ number_format($totalAlbums) }}</strong></article></div>
        <div class="col-6 col-xl-3"><article class="admin-card admin-stat"><span>Videos</span><strong>{{ number_format($totalVideos) }}</strong></article></div>
        <div class="col-6 col-xl-3"><article class="admin-card admin-stat"><span>Announcements</span><strong>{{ number_format($totalAnnouncements) }}</strong></article></div>
    </div>

    <div class="row g-4">
        @if (auth()->user()->can('applications.view'))
            <div class="col-xl-7"><section class="admin-card overflow-hidden">
                <div class="d-flex justify-content-between align-items-center gap-3 p-3 p-lg-4"><h2 class="admin-card-title">Recent applications</h2><a class="small" href="{{ route('admin.membership-applications.index') }}">View all</a></div>
                @if ($recentApplications->isNotEmpty())
                    <div class="table-responsive"><table class="table admin-table"><thead><tr><th>Applicant</th><th>Voice</th><th>Status</th></tr></thead><tbody>
                        @foreach ($recentApplications as $application)<tr><td><a href="{{ route('admin.membership-applications.show', $application) }}">{{ $application->full_name }}</a><small class="d-block text-secondary">{{ $application->application_number }}</small></td><td>{{ $application->voice_section }}</td><td><span class="admin-status status-{{ $application->status }}">{{ str_replace('_', ' ', $application->status) }}</span></td></tr>@endforeach
                    </tbody></table></div>
                @else<div class="admin-empty">No applications have been received.</div>@endif
            </section></div>
        @endif

        @if (auth()->user()->can('interviews.manage'))
            <div class="col-xl-5"><section class="admin-card p-3 p-lg-4"><h2 class="admin-card-title mb-3">Upcoming interviews</h2>
                @forelse ($upcomingInterviews as $interview)
                    <article class="admin-history-item"><a href="{{ route('admin.membership-applications.show', $interview->membershipApplication) }}">{{ $interview->membershipApplication->full_name }}</a><p class="text-secondary small mb-0">{{ $interview->scheduled_at->format('j M Y, g:i A') }} @if ($interview->venue) · {{ $interview->venue }} @endif</p></article>
                @empty<p class="text-secondary mb-0">No interviews are scheduled.</p>@endforelse
            </section></div>
        @endif

        <div class="col-12"><section class="admin-card p-3 p-lg-4"><h2 class="admin-card-title mb-3">Upcoming events</h2>
            @if ($upcomingEvents->isNotEmpty())<div class="row g-3">@foreach ($upcomingEvents as $event)<div class="col-md-6 col-xl-4"><div class="admin-history-item"><strong>{{ $event->title }}</strong><p class="text-secondary small mb-0">{{ $event->starts_at->format('j M Y, g:i A') }} · {{ $event->venue }}</p></div></div>@endforeach</div>@else<p class="text-secondary mb-0">No upcoming events are published.</p>@endif
        </section></div>
        @if ($recentActivities->isNotEmpty())
            <div class="col-12"><section class="admin-card p-3 p-lg-4"><div class="d-flex justify-content-between"><h2 class="admin-card-title mb-3">Recent administrative activity</h2><a href="{{ route('admin.audit.index') }}">Open audit log</a></div>
                @foreach ($recentActivities as $activity)<article class="admin-history-item"><strong>{{ $activity->description ?: str_replace('.', ' ', $activity->action) }}</strong><span class="text-secondary small"> · {{ $activity->actor?->name ?? 'System or public visitor' }} · {{ $activity->created_at->format('j M Y, g:i A') }}</span></article>@endforeach
            </section></div>
        @endif
    </div>
@endsection
