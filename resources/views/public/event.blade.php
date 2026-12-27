@extends('layouts.public')

@section('title', $event->title)
@section('description', Str::limit(strip_tags($event->description), 155))

@section('content')
    @include('public.partials.page-intro', [
        'heading' => $event->title,
        'summary' => $event->starts_at->format('l, j F Y · g:i A').' · '.$event->venue,
    ])
    <section class="page-content">
        <div class="container">
            <p class="mb-4"><a class="section-link" href="{{ route('events.index') }}"><span aria-hidden="true">←</span> Back to events</a></p>
            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <article class="about-panel">
                        <div class="card-meta mb-3">
                            {{ $event->starts_at->format('l, j F Y · g:i A') }}
                            @if ($event->ends_at)
                                – {{ $event->ends_at->isSameDay($event->starts_at) ? $event->ends_at->format('g:i A') : $event->ends_at->format('j F Y · g:i A') }}
                            @endif
                        </div>
                        <p class="mb-0">{!! nl2br(e($event->description)) !!}</p>
                    </article>
                </div>
                <aside class="col-lg-4">
                    <div class="contact-note">
                        <p class="section-kicker">Event details</p>
                        <h2>{{ $event->venue }}</h2>
                        @if ($event->address)<p>{{ $event->address }}</p>@endif
                        <p class="mb-0">{{ $event->starts_at->format('j F Y, g:i A') }}@if ($event->ends_at)<br>Ends {{ $event->ends_at->format('j F Y, g:i A') }}@endif</p>
                    </div>
                    @if ($event->poster_path)
                        <img class="img-fluid rounded mt-3" src="{{ Storage::disk('public')->url($event->poster_path) }}" alt="Poster for {{ $event->title }}" loading="lazy">
                    @endif
                </aside>
            </div>

            @if ($event->galleries->isNotEmpty())
                <div class="mt-5">
                    <div class="section-heading"><div><p class="section-kicker">Photographs</p><h2 class="section-title">Related galleries</h2></div></div>
                    <div class="row g-4">
                        @foreach ($event->galleries as $gallery)
                            <div class="col-md-6">
                                <article class="content-card">
                                    <div class="content-card-body">
                                        <h3><a href="{{ route('galleries.show', $gallery) }}">{{ $gallery->title }}</a></h3>
                                        @if ($gallery->description)<p>{{ Str::limit($gallery->description, 140) }}</p>@endif
                                        <a class="section-link" href="{{ route('galleries.show', $gallery) }}">View gallery <span aria-hidden="true">→</span></a>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
