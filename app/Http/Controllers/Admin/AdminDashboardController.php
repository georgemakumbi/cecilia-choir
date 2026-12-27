<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Announcement;
use App\Models\AuditLog;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\InterviewAssessment;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Song;
use App\Models\Video;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $administrator = request()->user();
        $canViewApplications = $administrator->can('applications.view');
        $canViewMembers = $administrator->can('members.view');
        $canManageInterviews = $administrator->can('interviews.manage');
        $canViewAudit = $administrator->can('audit.view');
        $canManageMessages = $administrator->can('contact_messages.manage');

        return view('admin.dashboard', [
            'pendingApplications' => $canViewApplications
                ? MembershipApplication::query()->whereIn('status', ['pending', 'under_review', 'shortlisted'])->count()
                : null,
            'approvedApplications' => $canViewApplications
                ? MembershipApplication::query()->where('status', 'approved')->count()
                : null,
            'rejectedApplications' => $canViewApplications
                ? MembershipApplication::query()->where('status', 'rejected')->count()
                : null,
            'activeMembers' => $canViewMembers ? Member::query()->where('status', 'active')->count() : null,
            'unreadMessages' => $canManageMessages ? ContactMessage::query()->whereNull('read_at')->count() : null,
            'upcomingInterviews' => $canManageInterviews
                ? InterviewAssessment::query()->with('membershipApplication:id,application_number,full_name')
                    ->where('status', 'scheduled')->where('scheduled_at', '>=', now())
                    ->orderBy('scheduled_at')->limit(5)->get()
                : collect(),
            'recentApplications' => $canViewApplications
                ? MembershipApplication::query()->latest('created_at')->limit(5)->get()
                : collect(),
            'upcomingEvents' => Event::query()->whereNotNull('published_at')->where('published_at', '<=', now())
                ->where('starts_at', '>=', now())->orderBy('starts_at')->limit(5)->get(),
            'totalAlbums' => Album::query()->count(),
            'totalSongs' => Song::query()->count(),
            'totalVideos' => Video::query()->count(),
            'totalAnnouncements' => Announcement::query()->count(),
            'recentActivities' => $canViewAudit
                ? AuditLog::query()->with('actor:id,name')->latest('created_at')->limit(8)->get()
                : collect(),
        ]);
    }
}
