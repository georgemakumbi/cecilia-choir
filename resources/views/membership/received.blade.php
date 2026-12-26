@extends('layouts.public')

@section('title', 'Application received')

@section('content')
    @include('public.partials.page-intro', ['heading' => 'Thank you for applying', 'summary' => 'Your membership application has been received and is awaiting review.'])
    <section class="page-content"><div class="container"><div class="about-panel mx-auto" style="max-width: 760px">
        @if (session('application_number'))
            <p class="section-kicker">Your application reference</p>
            <h2 class="section-title mb-3">{{ session('application_number') }}</h2>
        @endif
        <p class="mb-4">The choir membership team will review your application. If you are shortlisted, the team will contact you using the details you provided.</p>
        <a class="btn btn-choir" href="{{ route('home') }}">Return to the homepage</a>
    </div></div></section>
@endsection
