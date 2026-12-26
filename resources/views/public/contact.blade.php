@extends('layouts.public')

@section('title', 'Contact')
@section('description', 'Contact St. Cecilia Choir in Kampala, Uganda.')

@section('content')
    @include('public.partials.page-intro', ['heading' => 'Contact us', 'summary' => 'Send a message to St. Cecilia Choir. We welcome your questions and enquiries.'])
    <section class="page-content"><div class="container"><div class="row g-4 align-items-start">
        <div class="col-lg-7">
            @if (session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
            @if ($errors->any())<div class="alert alert-danger" role="alert">Please check the highlighted fields and try again.</div>@endif
            <form class="message-form" method="POST" action="{{ route('contact.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label" for="full_name">Full name</label><input class="form-control @error('full_name') is-invalid @enderror" id="full_name" name="full_name" value="{{ old('full_name') }}" autocomplete="name" maxlength="255" required>@error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-6"><label class="form-label" for="email">Email address</label><input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-12"><label class="form-label" for="phone">Phone number <span class="fw-normal text-secondary">(optional)</span></label><input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" maxlength="40">@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-12"><label class="form-label" for="subject">Subject</label><input class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" maxlength="180" required>@error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-12"><label class="form-label" for="message">Message</label><textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" maxlength="10000" required>{{ old('message') }}</textarea>@error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-12 pt-2"><button class="btn btn-choir" type="submit">Send message</button></div>
                </div>
            </form>
        </div>
        <aside class="col-lg-5"><div class="contact-note">
            <p class="section-kicker">Find us</p><h2>St. Cecilia Choir</h2>
            <p>{{ config('choir.location') }}</p>
            @if (config('choir.email'))<p><a class="link-light" href="mailto:{{ config('choir.email') }}">{{ config('choir.email') }}</a></p>@endif
            @if (config('choir.phone'))<p><a class="link-light" href="tel:{{ config('choir.phone') }}">{{ config('choir.phone') }}</a></p>@endif
            @foreach (config('choir.social_links', []) as $network => $url)
                @if ($url)<p class="mb-2"><a class="link-light" href="{{ $url }}" target="_blank" rel="noopener noreferrer">Follow us on {{ $network }}</a></p>@endif
            @endforeach
            <p class="mb-0 mt-4">Interested in singing with the choir? Write to us and we will share information about membership.</p>
        </div></aside>
    </div></div></section>
@endsection
