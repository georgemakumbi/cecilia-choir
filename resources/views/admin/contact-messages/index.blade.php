@extends('layouts.admin')

@section('title', 'Contact messages')

@section('content')
    <div class="admin-page-heading">
        <div>
            <h1>Contact messages</h1>
            <p>Review website enquiries and track which messages have been handled. {{ number_format($unreadCount) }} unread.</p>
        </div>
    </div>

    <section class="admin-card p-3 p-lg-4 mb-4" aria-label="Filter contact messages">
        <form class="row g-3 align-items-end" method="GET" action="{{ route('admin.contact-messages.index') }}">
            <div class="col-md-5"><label class="form-label admin-label" for="search">Search messages</label><input class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Sender name, email, or subject"></div>
            <div class="col-md-4"><label class="form-label admin-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">All messages</option><option value="unread" @selected($selectedStatus === 'unread')>Unread</option><option value="read" @selected($selectedStatus === 'read')>Read</option></select></div>
            <div class="col-md-3 d-flex gap-2"><button class="btn admin-primary" type="submit">Filter</button><a class="btn admin-secondary" href="{{ route('admin.contact-messages.index') }}">Clear</a></div>
        </form>
    </section>

    <section class="admin-card overflow-hidden" aria-label="Contact message records">
        @if ($messages->isNotEmpty())
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead><tr><th>Sender</th><th>Subject</th><th>Received</th><th>Status</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                    <tbody>
                    @foreach ($messages as $message)
                        <tr>
                            <td><strong>{{ $message->full_name }}</strong><small class="d-block text-secondary">{{ $message->email }}</small></td>
                            <td><a href="{{ route('admin.contact-messages.show', $message) }}">{{ $message->subject }}</a></td>
                            <td>{{ $message->created_at->format('j M Y, g:i A') }}</td>
                            <td><span class="admin-status {{ $message->read_at ? 'status-active' : 'status-shortlisted' }}">{{ $message->read_at ? 'Read' : 'Unread' }}</span></td>
                            <td><a href="{{ route('admin.contact-messages.show', $message) }}">Open</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">{{ $messages->links() }}</div>
        @else
            <div class="admin-empty">No contact messages match these filters.</div>
        @endif
    </section>
@endsection
