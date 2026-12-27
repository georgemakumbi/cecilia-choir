<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\InterviewAssessment;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Song;
use App\Models\Video;
use App\Services\AuditLogger;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        Gate::authorize('reports.view');
        $monthlyApplications = collect();
        $month = CarbonImmutable::now()->startOfMonth()->subMonths(11);
        for ($index = 0; $index < 12; $index++) {
            $nextMonth = $month->addMonth();
            $monthlyApplications->push([
                'month' => $month->format('M Y'),
                'count' => MembershipApplication::query()->where('created_at', '>=', $month)
                    ->where('created_at', '<', $nextMonth)->count(),
            ]);
            $month = $nextMonth;
        }

        return view('admin.reports.index', [
            'applicationsByStatus' => MembershipApplication::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'membersByVoice' => Member::query()->where('status', 'active')->selectRaw('voice_section, COUNT(*) as total')->groupBy('voice_section')->pluck('total', 'voice_section'),
            'membersByStatus' => Member::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'interviewsByOutcome' => InterviewAssessment::query()->where('status', 'completed')->selectRaw('outcome, COUNT(*) as total')->groupBy('outcome')->pluck('total', 'outcome'),
            'monthlyApplications' => $monthlyApplications,
            'contentTotals' => [
                'albums' => Album::query()->count(),
                'songs' => Song::query()->count(),
                'videos' => Video::query()->count(),
                'events' => Event::query()->count(),
                'announcements' => Announcement::query()->count(),
                'galleries' => Gallery::query()->count(),
            ],
            'publishedTotals' => [
                'albums' => Album::query()->whereNotNull('published_at')->where('published_at', '<=', now())->count(),
                'songs' => Song::query()->whereNotNull('published_at')->where('published_at', '<=', now())->count(),
                'videos' => Video::query()->whereNotNull('published_at')->where('published_at', '<=', now())->count(),
                'events' => Event::query()->whereNotNull('published_at')->where('published_at', '<=', now())->count(),
                'announcements' => Announcement::query()->whereNotNull('published_at')->where('published_at', '<=', now())->count(),
                'galleries' => Gallery::query()->whereNotNull('published_at')->where('published_at', '<=', now())->count(),
            ],
        ]);
    }

    public function members(Request $request, AuditLogger $audit): StreamedResponse
    {
        Gate::authorize('reports.export');
        $status = $request->query('status');
        abort_if($status && ! in_array($status, ['active', 'inactive', 'suspended'], true), 422);
        $audit->record('report.members_exported', $request->user(), null, [], [], ['status' => $status ?: 'all']);

        return response()->streamDownload(function () use ($status): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Member number', 'Full name', 'Email', 'Phone', 'Voice section', 'Status', 'Joined at']);
            Member::query()->when($status, fn (Builder $query): Builder => $query->where('status', $status))->orderBy('id')->cursor()
                ->each(fn (Member $member) => fputcsv($stream, array_map($this->safeCell(...), [
                    $member->member_number, $member->full_name, $member->email, $member->phone,
                    $member->voice_section, $member->status, $member->joined_at->toDateString(),
                ])));
            fclose($stream);
        }, 'choir-members.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function applications(Request $request, AuditLogger $audit): StreamedResponse
    {
        Gate::authorize('reports.export');
        $status = $request->query('status');
        abort_if($status && ! in_array($status, ['pending', 'under_review', 'shortlisted', 'approved', 'rejected'], true), 422);
        $audit->record('report.applications_exported', $request->user(), null, [], [], ['status' => $status ?: 'all']);

        return response()->streamDownload(function () use ($status): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Application number', 'Full name', 'Email', 'Phone', 'Voice section', 'Status', 'Received at']);
            MembershipApplication::query()->when($status, fn (Builder $query): Builder => $query->where('status', $status))->orderBy('id')->cursor()
                ->each(fn (MembershipApplication $application) => fputcsv($stream, array_map($this->safeCell(...), [
                    $application->application_number, $application->full_name, $application->email, $application->phone,
                    $application->voice_section, $application->status, $application->created_at->toDateTimeString(),
                ])));
            fclose($stream);
        }, 'membership-applications.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function safeCell(string $value): string
    {
        return preg_match('/\A[\s]*[=+@-]/u', $value) ? "\t".$value : $value;
    }
}
