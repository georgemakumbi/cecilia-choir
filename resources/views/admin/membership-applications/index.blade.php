@extends('layouts.admin')

@section('title', 'Membership applications')

@section('content')
    <div class="admin-page-heading">
        <div><h1>Membership applications</h1><p>Review applications and follow each recruitment record.</p></div>
    </div>

    <section class="admin-card p-3 p-lg-4 mb-4" aria-label="Filter applications">
        <form class="row g-3 align-items-end" method="GET" action="{{ route('admin.membership-applications.index') }}">
            <div class="col-md-5"><label class="form-label admin-label" for="search">Search applications</label><input class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Name, email, or application number"></div>
            <div class="col-md-4"><label class="form-label admin-label" for="status">Application status</label><select class="form-select" id="status" name="status"><option value="">All statuses</option>@foreach ($statuses as $status)<option value="{{ $status }}" @selected($selectedStatus === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>@endforeach</select></div>
            <div class="col-md-3 d-flex gap-2"><button class="btn admin-primary" type="submit">Filter</button><a class="btn admin-secondary" href="{{ route('admin.membership-applications.index') }}">Clear</a></div>
        </form>
    </section>

    <section class="admin-card overflow-hidden" aria-label="Application records">
        @if ($applications->isNotEmpty())
            <div class="table-responsive"><table class="table admin-table">
                <thead><tr><th>Application</th><th>Applicant</th><th>Voice section</th><th>Status</th><th>Interviews</th><th>Received</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>
                @foreach ($applications as $application)
                    <tr>
                        <td><a href="{{ route('admin.membership-applications.show', $application) }}">{{ $application->application_number }}</a></td>
                        <td><strong>{{ $application->full_name }}</strong><small class="d-block text-secondary">{{ $application->email }}</small></td>
                        <td>{{ $application->voice_section }}</td>
                        <td><span class="admin-status status-{{ $application->status }}">{{ str_replace('_', ' ', $application->status) }}</span></td>
                        <td>{{ $application->interview_assessments_count }}</td>
                        <td>{{ $application->created_at->format('j M Y') }}</td>
                        <td><a href="{{ route('admin.membership-applications.show', $application) }}">Review</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
            <div class="p-3">{{ $applications->links() }}</div>
        @else
            <div class="admin-empty">No applications match these filters.</div>
        @endif
    </section>
@endsection
