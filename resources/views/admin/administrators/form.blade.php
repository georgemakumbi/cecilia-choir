@extends('layouts.admin')

@section('title', $administrator ? 'Edit '.$administrator->name : 'Add administrator')

@section('content')
    <div class="admin-page-heading">
        <div>
            <h1>{{ $administrator ? 'Edit administrator' : 'Add administrator' }}</h1>
            <p>{{ $administrator ? 'Update role, contact details, active status, or password.' : 'Create a new administrator account with a strong password.' }}</p>
        </div>
        <a class="btn admin-secondary" href="{{ route('admin.administrators.index') }}">Back to administrators</a>
    </div>

    <form class="admin-form-section" method="POST" action="{{ $administrator ? route('admin.administrators.update', $administrator) : route('admin.administrators.store') }}">
        @csrf
        @if ($administrator) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="name">Full name</label><input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $administrator?->name) }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label" for="email">Email address</label><input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $administrator?->email) }}" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6">
                <label class="form-label" for="role">Role</label>
                <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                    <option value="">Choose role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role }}" @selected(old('role', $administrator?->roles->first()?->name) === $role)>{{ $role }}</option>
                    @endforeach
                </select>
                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $administrator ? $administrator->is_active : true))>
                    <label class="form-check-label" for="is_active">Account is active and allowed to sign in</label>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password">{{ $administrator ? 'New password (optional)' : 'Password (minimum 12 characters)' }}</label>
                <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="new-password" @if (! $administrator) required @endif>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password_confirmation">Confirm password</label>
                <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @if (! $administrator) required @endif>
            </div>
            <div class="col-12">
                <button class="btn admin-primary" type="submit">{{ $administrator ? 'Save changes' : 'Create administrator' }}</button>
            </div>
        </div>
    </form>
@endsection
