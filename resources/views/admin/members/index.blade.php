@extends('layouts.admin')

@section('title', 'Members')

@section('content')
    <div class="admin-page-heading">
        <div><h1>Members</h1><p>Choir members are maintained as records and do not use administrator login accounts.</p></div>
        @if (auth()->user()->can('create', \App\Models\Member::class))<a class="btn admin-primary" href="{{ route('admin.members.create') }}">Add member</a>@endif
    </div>
    <section class="admin-card p-3 p-lg-4 mb-4" aria-label="Filter members">
        <form class="row g-3 align-items-end" method="GET" action="{{ route('admin.members.index') }}">
            <div class="col-md-4"><label class="form-label admin-label" for="search">Search members</label><input class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Name, email, or member number"></div>
            <div class="col-md-3"><label class="form-label admin-label" for="status">Member status</label><select class="form-select" id="status" name="status"><option value="">All statuses</option>@foreach ($statuses as $status)<option value="{{ $status }}" @selected($selectedStatus === $status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label admin-label" for="voice_section">Voice section</label><select class="form-select" id="voice_section" name="voice_section"><option value="">All sections</option>@foreach ($voiceSections as $section)<option value="{{ $section }}" @selected($selectedVoiceSection === $section)>{{ $section }}</option>@endforeach</select></div>
            <div class="col-md-2 d-flex gap-2"><button class="btn admin-primary" type="submit">Filter</button><a class="btn admin-secondary" href="{{ route('admin.members.index') }}">Clear</a></div>
        </form>
    </section>
    <section class="admin-card overflow-hidden" aria-label="Member records">
        @if ($members->isNotEmpty())
            <div class="table-responsive"><table class="table admin-table">
                <thead><tr><th>Member number</th><th>Name</th><th>Voice section</th><th>Email</th><th>Joined</th><th>Status</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>@foreach ($members as $member)
                    <tr><td><a href="{{ route('admin.members.show', $member) }}">{{ $member->member_number }}</a></td><td>{{ $member->full_name }}</td><td>{{ $member->voice_section }}</td><td>{{ $member->email }}</td><td>{{ $member->joined_at->format('j M Y') }}</td><td><span class="admin-status status-{{ $member->status }}">{{ $member->status }}</span></td><td>@if (auth()->user()->can('update', $member))<a href="{{ route('admin.members.edit', $member) }}">Edit</a>@endif</td></tr>
                @endforeach</tbody>
            </table></div>
            <div class="p-3">{{ $members->links() }}</div>
        @else
            <div class="admin-empty">No member records match these filters.</div>
        @endif
    </section>
@endsection
