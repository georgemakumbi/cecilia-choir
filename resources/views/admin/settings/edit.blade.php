@extends('layouts.admin')

@section('title', 'Site settings')

@section('content')
    <div class="admin-page-heading">
        <div>
            <h1>Site settings</h1>
            <p>Update public choir identity, contact details, and social media links.</p>
        </div>
    </div>

    <form class="admin-form-section" method="POST" action="{{ route('admin.settings.update') }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="name">Choir name</label><input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $values['name']) }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label" for="location">Location</label><input class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', $values['location']) }}" required>@error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-12"><label class="form-label" for="tagline">Tagline</label><input class="form-control @error('tagline') is-invalid @enderror" id="tagline" name="tagline" value="{{ old('tagline', $values['tagline']) }}" required>@error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label" for="mission">Mission</label><textarea class="form-control @error('mission') is-invalid @enderror" id="mission" name="mission" rows="3" required>{{ old('mission', $values['mission']) }}</textarea>@error('mission')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label" for="vision">Vision</label><textarea class="form-control @error('vision') is-invalid @enderror" id="vision" name="vision" rows="3" required>{{ old('vision', $values['vision']) }}</textarea>@error('vision')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-12"><label class="form-label" for="values">Core values (comma-separated)</label><input class="form-control @error('values') is-invalid @enderror" id="values" name="values" value="{{ old('values', $values['values']) }}" required>@error('values')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label" for="email">Contact email <span class="fw-normal text-secondary">(optional)</span></label><input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $values['email']) }}">@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label" for="phone">Contact phone <span class="fw-normal text-secondary">(optional)</span></label><input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $values['phone']) }}">@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label" for="facebook_url">Facebook URL <span class="fw-normal text-secondary">(optional)</span></label><input class="form-control @error('facebook_url') is-invalid @enderror" id="facebook_url" name="facebook_url" type="url" value="{{ old('facebook_url', $values['facebook_url']) }}">@error('facebook_url')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label" for="instagram_url">Instagram URL <span class="fw-normal text-secondary">(optional)</span></label><input class="form-control @error('instagram_url') is-invalid @enderror" id="instagram_url" name="instagram_url" type="url" value="{{ old('instagram_url', $values['instagram_url']) }}">@error('instagram_url')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-4"><label class="form-label" for="youtube_url">YouTube URL <span class="fw-normal text-secondary">(optional)</span></label><input class="form-control @error('youtube_url') is-invalid @enderror" id="youtube_url" name="youtube_url" type="url" value="{{ old('youtube_url', $values['youtube_url']) }}">@error('youtube_url')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-12"><button class="btn admin-primary" type="submit">Save settings</button></div>
        </div>
    </form>
@endsection
