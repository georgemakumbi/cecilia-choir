@extends('layouts.public')

@section('title', 'About us')
@section('description', 'Learn about St. Cecilia Choir, its identity, values, and shared love of choral music.')

@section('content')
    @include('public.partials.page-intro', ['heading' => 'About the choir', 'summary' => 'A choir community in Kampala, brought together by music and a shared purpose.'])
    <section class="page-content">
        <div class="container">
            <div class="about-panel mb-5">
                <p class="section-kicker">Our identity</p>
                <h2 class="section-title mb-4">A place for voices to come together</h2>
                <p>St. Cecilia Choir is based in {{ config('choir.location') }}. We gather to rehearse, sing, and share choral music with our community.</p>
                <p class="mb-0">Our name honours St. Cecilia, the patron saint of music. The choir’s identity is expressed in our guiding words: “{{ config('choir.tagline') }}”</p>
            </div>
            <div class="row g-3">
                <div class="col-md-4"><article class="value-item"><h2>Our mission</h2><p>{{ config('choir.mission') }}</p></article></div>
                <div class="col-md-4"><article class="value-item"><h2>Our vision</h2><p>{{ config('choir.vision') }}</p></article></div>
                <div class="col-md-4"><article class="value-item"><h2>Our values</h2><p>{{ implode(', ', config('choir.values')) }}.</p></article></div>
            </div>
            <div class="mt-5 text-center"><a class="btn btn-choir" href="{{ route('contact.create') }}">Connect with us</a></div>
        </div>
    </section>
@endsection
