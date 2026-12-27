@extends('layouts.admin')

@section('title', $member ? 'Edit '.$member->member_number : 'Add member')

@section('content')
    <div class="admin-page-heading">
        <div>
            <h1>{{ $member ? 'Edit member' : 'Add choir member' }}</h1>
            <p>{{ $member ? 'Update member profile details, voice placement, or status.' : 'Create a record for an existing choir member without a web application.' }}</p>
        </div>
        <a class="btn admin-secondary" href="{{ $member ? route('admin.members.show', $member) : route('admin.members.index') }}">Cancel</a>
    </div>

    <form class="admin-form-section" method="POST" action="{{ $member ? route('admin.members.update', $member) : route('admin.members.store') }}">
        @csrf
        @if ($member) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="full_name">Full name</label><input class="form-control @error('full_name') is-invalid @enderror" id="full_name" name="full_name" value="{{ old('full_name', $member?->full_name) }}" maxlength="255" required>@error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label" for="email">Email address</label><input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $member?->email) }}" maxlength="255" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label" for="phone">Phone number</label><input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" type="tel" value="{{ old('phone', $member?->phone) }}" maxlength="40" required>@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label" for="voice_section">Voice section</label><select class="form-select @error('voice_section') is-invalid @enderror" id="voice_section" name="voice_section" required>@foreach ($voiceSections as $section)<option value="{{ $section }}" @selected(old('voice_section', $member?->voice_section) === $section)>{{ $section }}</option>@endforeach</select>@error('voice_section')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label" for="status">Member status</label><select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>@foreach ($statuses as $status)<option value="{{ $status }}" @selected(old('status', $member?->status ?? 'active') === $status)>{{ ucfirst($status) }}</option>@endforeach</select>@error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label" for="joined_at">Joined date</label><input class="form-control @error('joined_at') is-invalid @enderror" id="joined_at" name="joined_at" type="date" value="{{ old('joined_at', $member?->joined_at?->toDateString() ?? today()->toDateString()) }}" max="{{ today()->toDateString() }}" required>@error('joined_at')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label" for="gender">Gender <span class="fw-normal text-secondary">(optional)</span></label><select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender"><option value="">Not provided</option><option value="female" @selected(old('gender', $member?->gender) === 'female')>Female</option><option value="male" @selected(old('gender', $member?->gender) === 'male')>Male</option><option value="prefer_not_to_say" @selected(old('gender', $member?->gender) === 'prefer_not_to_say')>Prefer not to say</option></select>@error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label" for="date_of_birth">Date of birth <span class="fw-normal text-secondary">(optional)</span></label><input class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $member?->date_of_birth?->toDateString()) }}" max="{{ today()->subDay()->toDateString() }}">@error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-12"><label class="form-label" for="residential_address">Residential address <span class="fw-normal text-secondary">(optional)</span></label><textarea class="form-control @error('residential_address') is-invalid @enderror" id="residential_address" name="residential_address" rows="2" maxlength="2000">{{ old('residential_address', $member?->residential_address) }}</textarea>@error('residential_address')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-12 d-flex gap-2">
                <button class="btn admin-primary" type="submit">{{ $member ? 'Save changes' : 'Create member' }}</button>
                @if ($member && auth()->user()->can('delete', $member))
                    <button class="btn btn-outline-danger" type="submit" form="delete-member">Archive member</button>
                @endif
            </div>
        </div>
    </form>

    @if ($member && auth()->user()->can('delete', $member))
        <form id="delete-member" method="POST" action="{{ route('admin.members.destroy', $member) }}" onsubmit="return confirm('Archive this member record?');">@csrf @method('DELETE')</form>
    @endif
@endsection
