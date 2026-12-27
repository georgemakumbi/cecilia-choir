@extends('layouts.admin')

@section('title', $contactMessage->subject)

@section('content')
    <div class="admin-page-heading">
        <div>
            <p class="admin-label mb-2">Contact message</p>
            <h1>{{ $contactMessage->subject }}</h1>
            <p>Received {{ $contactMessage->created_at->format('j F Y, g:i A') }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="admin-status {{ $contactMessage->read_at ? 'status-active' : 'status-shortlisted' }}">{{ $contactMessage->read_at ? 'Read' : 'Unread' }}</span>
            <a class="btn admin-secondary" href="{{ route('admin.contact-messages.index') }}">Back to inbox</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <section class="admin-card p-4">
                <h2 class="admin-card-title mb-3">Message</h2>
                <p class="admin-value mb-0" style="white-space: pre-line;">{{ $contactMessage->message }}</p>
            </section>
        </div>

        <aside class="col-lg-4">
            <section class="admin-card p-4 mb-4">
                <h2 class="admin-card-title mb-3">Sender details</h2>
                <div class="mb-3"><div class="admin-label">Name</div><p class="admin-value">{{ $contactMessage->full_name }}</p></div>
                <div class="mb-3"><div class="admin-label">Email</div><p class="admin-value"><a href="mailto:{{ $contactMessage->email }}?subject={{ rawurlencode('Re: '.$contactMessage->subject) }}">{{ $contactMessage->email }}</a></p></div>
                <div class="mb-3"><div class="admin-label">Phone</div><p class="admin-value">{{ $contactMessage->phone ?: 'Not provided' }}</p></div>
                @if ($contactMessage->read_at)
                    <div class="mb-0"><div class="admin-label">Marked read</div><p class="admin-value mb-0">{{ $contactMessage->read_at->format('j F Y, g:i A') }}</p></div>
                @endif
            </section>

            <section class="admin-form-section">
                <h2>Actions</h2>
                <div class="d-flex flex-column gap-2">
                    <a class="btn admin-primary" href="mailto:{{ $contactMessage->email }}?subject={{ rawurlencode('Re: '.$contactMessage->subject) }}">Reply by email</a>
                    <form method="POST" action="{{ route('admin.contact-messages.toggle-read', $contactMessage) }}">
                        @csrf @method('PATCH')
                        <button class="btn admin-secondary w-100" type="submit">{{ $contactMessage->read_at ? 'Mark as unread' : 'Mark as read' }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" onsubmit="return confirm('Delete this contact message permanently?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger w-100" type="submit">Delete message</button>
                    </form>
                </div>
            </section>
        </aside>
    </div>
@endsection
