@extends('layouts.admin')

@section('title', $member->member_number)

@section('content')
    <div class="admin-page-heading">
        <div><p class="admin-label mb-2">{{ $member->member_number }}</p><h1>{{ $member->full_name }}</h1><p>Member since {{ $member->joined_at->format('j F Y') }}</p></div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="admin-status status-{{ $member->status }}">{{ $member->status }}</span>
            @if (auth()->user()->can('update', $member))<a class="btn admin-primary" href="{{ route('admin.members.edit', $member) }}">Edit member</a>@endif
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-7"><section class="admin-card p-4"><h2 class="admin-card-title mb-4">Member details</h2><div class="row g-4">
            <div class="col-md-6"><div class="admin-label">Email</div><p class="admin-value"><a href="mailto:{{ $member->email }}">{{ $member->email }}</a></p></div>
            <div class="col-md-6"><div class="admin-label">Phone</div><p class="admin-value"><a href="tel:{{ $member->phone }}">{{ $member->phone }}</a></p></div>
            <div class="col-md-4"><div class="admin-label">Voice section</div><p class="admin-value">{{ $member->voice_section }}</p></div>
            <div class="col-md-4"><div class="admin-label">Gender</div><p class="admin-value">{{ $member->gender ? str_replace('_', ' ', $member->gender) : 'Not provided' }}</p></div>
            <div class="col-md-4"><div class="admin-label">Date of birth</div><p class="admin-value">{{ $member->date_of_birth?->format('j F Y') ?? 'Not provided' }}</p></div>
            <div class="col-12"><div class="admin-label">Address</div><p class="admin-value mb-0">{{ $member->residential_address ?: 'Not provided' }}</p></div>
        </div></section></div>
        <div class="col-lg-5">
            <section class="admin-card p-4">
                <h2 class="admin-card-title mb-3">Application record</h2>
                @if ($member->membershipApplication)
                    <p class="text-secondary">Approved membership application</p>
                    <a href="{{ route('admin.membership-applications.show', $member->membershipApplication) }}">{{ $member->membershipApplication->application_number }}</a>
                @else
                    <p class="text-secondary mb-0">Added directly by an administrator without an online application.</p>
                @endif
            </section>
        </div>
    </div>
@endsection
