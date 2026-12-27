@extends('layouts.public')

@section('title', 'Events')
@section('description', 'See upcoming St. Cecilia Choir events and revisit past activities.')

@section('content')
    @include('public.partials.page-intro', ['heading' => 'Events', 'summary' => 'Find out where St. Cecilia Choir will be singing and gathering next.'])
    <section class="page-content"><div class="container">
        <div class="section-heading"><div><p class="section-kicker">What is coming up</p><h2 class="section-title">Upcoming events</h2></div></div>
        @if ($upcomingEvents->isNotEmpty())
            <div class="row g-3">
                @foreach ($upcomingEvents as $event)
                    <div class="col-lg-6">
                        <article class="event-card h-100">
                            <div class="date-block"><strong>{{ $event->starts_at->format('d') }}</strong><span>{{ $event->starts_at->format('M') }}</span></div>
                            <div class="flex-grow-1">
                                <div class="card-meta">
                                    {{ $event->starts_at->format('l, j F Y · g:i A') }}
                                    @if ($event->ends_at)
                                        – {{ $event->ends_at->isSameDay($event->starts_at) ? $event->ends_at->format('g:i A') : $event->ends_at->format('j F Y · g:i A') }}
                                    @endif
                                </div>
                                <h3><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h3><p>{{ $event->venue }} @if ($event->address) · {{ $event->address }} @endif</p>
                                <p class="mt-2">{!! nl2br(e($event->description)) !!}</p>
                                @if ($event->poster_path)<img class="img-fluid rounded mt-2" src="{{ Storage::disk('public')->url($event->poster_path) }}" alt="Poster for {{ $event->title }}" loading="lazy">@endif
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $upcomingEvents->links() }}</div>
        @else
            <div class="empty-state"><p>No upcoming events have been published yet.</p></div>
        @endif

        <div class="section-heading mt-5"><div><p class="section-kicker">Looking back</p><h2 class="section-title">Past events</h2></div></div>
        @if ($pastEvents->isNotEmpty())
            <div class="row g-3">
                @foreach ($pastEvents as $event)
                    <div class="col-lg-6">
                        <article class="content-card">
                            <div class="content-card-body">
                                <div class="card-meta">{{ $event->starts_at->format('j F Y') }} · {{ $event->venue }}</div>
                                <h2><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h2>
                                <p class="{{ $event->galleries->isNotEmpty() ? 'mb-2' : 'mb-0' }}">{!! nl2br(e($event->description)) !!}</p>
                                @if ($event->galleries->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach ($event->galleries as $gallery)
                                            <a class="section-link" href="{{ route('galleries.show', $gallery) }}">Photos: {{ $gallery->title }} <span aria-hidden="true">→</span></a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $pastEvents->links() }}</div>
        @else
            <div class="empty-state"><p>Published past events will be listed here.</p></div>
        @endif
    </div></section>
@endsection
