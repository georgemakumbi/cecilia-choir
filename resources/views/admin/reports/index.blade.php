@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
    <div class="admin-page-heading"><div><h1>Choir reports</h1><p>Membership, recruitment, and interview activity.</p></div>
        @if (auth()->user()->can('reports.export'))
            <div class="d-flex flex-wrap gap-2">
                <form class="d-flex gap-1" method="GET" action="{{ route('admin.reports.members') }}">
                    <select class="form-select form-select-sm" name="status" aria-label="Filter members export by status">
                        <option value="">All members</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="suspended">Suspended</option>
                    </select>
                    <button class="btn admin-secondary btn-sm text-nowrap" type="submit">Export members CSV</button>
                </form>
                <form class="d-flex gap-1" method="GET" action="{{ route('admin.reports.applications') }}">
                    <select class="form-select form-select-sm" name="status" aria-label="Filter applications export by status">
                        <option value="">All applications</option>
                        <option value="pending">Pending</option>
                        <option value="under_review">Under review</option>
                        <option value="shortlisted">Shortlisted</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                    <button class="btn admin-primary btn-sm text-nowrap" type="submit">Export applications CSV</button>
                </form>
            </div>
        @endif
    </div>
    <div class="row g-4">
        <div class="col-lg-6"><section class="admin-card p-3 p-lg-4"><h2 class="admin-card-title mb-3">Applications by status</h2>@forelse ($applicationsByStatus as $status => $total)<div class="d-flex justify-content-between admin-history-item"><span class="text-capitalize">{{ str_replace('_', ' ', $status) }}</span><strong>{{ number_format($total) }}</strong></div>@empty<p class="text-secondary">No applications recorded yet.</p>@endforelse</section></div>
        <div class="col-lg-6"><section class="admin-card p-3 p-lg-4"><h2 class="admin-card-title mb-3">Active members by voice section</h2>@forelse ($membersByVoice as $section => $total)<div class="d-flex justify-content-between admin-history-item"><span>{{ $section }}</span><strong>{{ number_format($total) }}</strong></div>@empty<p class="text-secondary">No active members recorded yet.</p>@endforelse</section></div>
        <div class="col-lg-6"><section class="admin-card p-3 p-lg-4"><h2 class="admin-card-title mb-3">Members by status</h2>@forelse ($membersByStatus as $status => $total)<div class="d-flex justify-content-between admin-history-item"><span class="text-capitalize">{{ $status }}</span><strong>{{ number_format($total) }}</strong></div>@empty<p class="text-secondary">No members recorded yet.</p>@endforelse</section></div>
        <div class="col-lg-6"><section class="admin-card p-3 p-lg-4"><h2 class="admin-card-title mb-3">Completed interview outcomes</h2>@forelse ($interviewsByOutcome as $outcome => $total)<div class="d-flex justify-content-between admin-history-item"><span class="text-capitalize">{{ $outcome }}</span><strong>{{ number_format($total) }}</strong></div>@empty<p class="text-secondary">No interviews assessed yet.</p>@endforelse</section></div>
        <div class="col-12"><section class="admin-card p-3 p-lg-4"><h2 class="admin-card-title mb-3">Applications received over the last 12 months</h2><div class="table-responsive"><table class="table admin-table"><thead><tr><th>Month</th><th>Applications received</th></tr></thead><tbody>@foreach ($monthlyApplications as $row)<tr><td>{{ $row['month'] }}</td><td>{{ number_format($row['count']) }}</td></tr>@endforeach</tbody></table></div></section></div>
        <div class="col-12"><section class="admin-card p-3 p-lg-4"><h2 class="admin-card-title mb-3">Published content</h2><div class="table-responsive"><table class="table admin-table"><thead><tr><th>Content type</th><th>Total records</th><th>Published</th></tr></thead><tbody>@foreach ($contentTotals as $type => $total)<tr><td class="text-capitalize">{{ $type }}</td><td>{{ number_format($total) }}</td><td>{{ number_format($publishedTotals[$type]) }}</td></tr>@endforeach</tbody></table></div></section></div>
    </div>
@endsection
