@extends('layouts.admin')

@section('title', 'My account')

@section('content')
    <div class="admin-page-heading">
        <div>
            <h1>My account</h1>
            <p>Manage your administrator profile and password. Role: {{ $administrator->roles->pluck('name')->join(', ') ?: 'None' }}.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <form class="admin-form-section" method="POST" action="{{ route('admin.profile.update') }}">
                @csrf @method('PUT')
                <h2>Profile details</h2>
                <div class="mb-3"><label class="form-label" for="name">Full name</label><input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $administrator->name) }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $administrator->email) }}" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <button class="btn admin-primary" type="submit">Save profile</button>
            </form>
        </div>

        <div class="col-lg-6">
            <form class="admin-form-section" method="POST" action="{{ route('admin.profile.password') }}">
                @csrf @method('PUT')
                <h2>Change password</h2>
                <div class="mb-3"><label class="form-label" for="current_password">Current password</label><input class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" type="password" autocomplete="current-password" required>@error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label" for="password">New password (minimum 12 characters)</label><input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="new-password" required>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label" for="password_confirmation">Confirm new password</label><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
                <button class="btn admin-primary" type="submit">Update password</button>
            </form>
        </div>
    </div>
@endsection
