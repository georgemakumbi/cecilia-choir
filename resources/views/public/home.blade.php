@extends('layouts.public')

@section('title', 'Home')
@section('description', 'Discover St. Cecilia Choir of Kampala: our music, performances, events, and community.')

@section('content')
    <section class="hero">
        <div class="container">
            <div class="hero-copy">
                <span class="eyebrow">Choral music · Kampala</span>
                <h1 class="display-title">United in harmony,<br>singing to the glory of God.</h1>
                <p class="hero-lead">Welcome to St. Cecilia Choir. Explore our music, meet us through our performances, and find out what is happening in the choir.</p>
                <div class="hero-actions">
                    <a class="btn btn-choir" href="{{ route('music.index') }}">Explore our music</a>
                    <a class="btn btn-outline-light" href="{{ route('about') }}">About the choir</a>
                </div>
            </div>
            <div class="hero-seal" aria-hidden="true">St. Cecilia<br>Choir<br>Kampala</div>
        </div>
    </section>

    <div class="intro-band">
        <div class="container">
            <p>“{{ config('choir.tagline') }}”</p>
        </div>
    </div>

    <section class="section-space bg-paper">
        <div class="container">
            <div class="section-heading">
                <div><p class="section-kicker">Listen</p><h2 class="section-title">Music from the choir</h2></div>
                <a class="section-link" href="{{ route('music.index') }}">All music <span aria-hidden="true">→</span></a>
            </div>
            @if ($albums->isNotEmpty())
                <div class="row g-4">
                    @foreach ($albums as $album)
                        <div class="col-md-4">
                            <article class="content-card">
                                <div class="cover-art">
                                    @if ($album->artwork_path)
                                        <img src="{{ Storage::disk('public')->url($album->artwork_path) }}" alt="Cover artwork for {{ $album->title }}">
                                    @else
                                        <span class="cover-title">{{ $album->title }}</span>
                                    @endif
                                </div>
                                <div class="content-card-body">
                                    <div class="card-meta">Album @if ($album->release_year) · {{ $album->release_year }} @endif</div>
                                    <h3><a href="{{ route('music.albums.show', $album) }}">{{ $album->title }}</a></h3>
                                    @if ($album->description)<p class="mb-0">{{ Str::limit($album->description, 130) }}</p>@endif
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
            @if ($songs->isNotEmpty())
                <div class="row g-4 {{ $albums->isNotEmpty() ? 'mt-2' : '' }}">
                    @foreach ($songs as $song)
                        <div class="col-lg-6">
                            <div class="song-row">
                                <div><p class="song-name">{{ $song->title }}</p><p class="song-detail">{{ $song->album?->title ?? config('choir.name') }}</p></div>
                                @if ($song->audio_path)<audio controls preload="none" aria-label="Play {{ $song->title }}"><source src="{{ Storage::disk('public')->url($song->audio_path) }}"></audio>@endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif ($albums->isEmpty())
                <div class="empty-state"><p>Choir music will appear here as it is published.</p></div>
            @endif
        </div>
    </section>

    <section class="section-space bg-paper">
        <div class="container">
            <div class="section-heading">
                <div><p class="section-kicker">Watch</p><h2 class="section-title">Choir performances</h2></div>
                <a class="section-link" href="{{ route('videos.index') }}">All videos <span aria-hidden="true">→</span></a>
            </div>
            @if ($videos->isNotEmpty())
                <div class="row g-4">
                    @foreach ($videos as $video)
                        <div class="col-md-6">
                            <article class="content-card">
                                @if ($video->youtubeEmbedUrl())
                                    <div class="video-frame"><iframe src="{{ $video->youtubeEmbedUrl() }}" title="{{ $video->title }}" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>
                                @elseif ($video->uploadedVideoUrl())
                                    <div class="video-frame"><video controls preload="metadata"><source src="{{ $video->uploadedVideoUrl() }}">Your browser does not support video playback.</video></div>
                                @elseif ($video->thumbnail_path)
                                    <img class="w-100" src="{{ Storage::disk('public')->url($video->thumbnail_path) }}" alt="Thumbnail for {{ $video->title }}" loading="lazy">
                                @endif
                                <div class="content-card-body"><div class="card-meta">{{ $video->published_at->format('j F Y') }}</div><h3>{{ $video->title }}</h3>@if ($video->description)<p class="mb-0">{{ $video->description }}</p>@endif</div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state"><p>Published choir videos will be featured here.</p></div>
            @endif
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="section-heading">
                <div><p class="section-kicker">Gather</p><h2 class="section-title">Upcoming events</h2></div>
                <a class="section-link" href="{{ route('events.index') }}">View events <span aria-hidden="true">→</span></a>
            </div>
            @if ($events->isNotEmpty())
                <div class="row g-3">
                    @foreach ($events as $event)
                        <div class="col-lg-4">
                            <article class="event-card h-100">
                                <div class="date-block"><strong>{{ $event->starts_at->format('d') }}</strong><span>{{ $event->starts_at->format('M') }}</span></div>
                                <div><h3><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h3><p>{{ $event->venue }} · {{ $event->starts_at->format('g:i A') }}</p></div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state"><p>There are no upcoming events published right now. Please check again soon.</p></div>
            @endif
        </div>
    </section>

    <section class="section-space bg-paper">
        <div class="container">
            <div class="section-heading">
                <div><p class="section-kicker">From the choir</p><h2 class="section-title">Latest announcements</h2></div>
                <a class="section-link" href="{{ route('announcements.index') }}">All announcements <span aria-hidden="true">→</span></a>
            </div>
            @if ($announcements->isNotEmpty())
                <div class="row g-4">
                    @foreach ($announcements as $announcement)
                        <div class="col-md-4">
                            <article class="content-card"><div class="content-card-body">
                                <div class="card-meta">{{ $announcement->published_at->format('j F Y') }} @if ($announcement->category) · {{ $announcement->category }} @endif</div>
                                <h3><a href="{{ route('announcements.show', $announcement) }}">{{ $announcement->title }}</a></h3>
                                <p class="mb-0">{{ Str::limit(strip_tags($announcement->body), 150) }}</p>
                            </div></article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state"><p>New announcements from the choir will be shared here.</p></div>
            @endif
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="section-heading">
                <div><p class="section-kicker">In pictures</p><h2 class="section-title">Moments together</h2></div>
                <a class="section-link" href="{{ route('galleries.index') }}">Visit the gallery <span aria-hidden="true">→</span></a>
            </div>
            @php($photos = $galleries->flatMap(fn ($gallery) => $gallery->images->take(4))->take(4))
            @if ($photos->isNotEmpty())
                <div class="photo-grid">
                    @foreach ($photos as $photo)
                        <figure class="photo-tile m-0">
                            <img src="{{ Storage::disk('public')->url($photo->image_path) }}" alt="{{ $photo->alt_text ?: $photo->caption ?: 'St. Cecilia Choir gallery photograph' }}" loading="lazy" data-lightbox-src="{{ Storage::disk('public')->url($photo->image_path) }}" data-lightbox-caption="{{ $photo->caption ?: $photo->alt_text ?: 'St. Cecilia Choir' }}" style="cursor: zoom-in;">
                            @if ($photo->caption)<figcaption>{{ $photo->caption }}</figcaption>@endif
                        </figure>
                    @endforeach
                </div>
            @else
                <div class="empty-state"><p>Choir photographs will appear here as galleries are published.</p></div>
            @endif
        </div>
    </section>

    <section class="section-space bg-paper">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8"><p class="section-kicker">Sing with us</p><h2 class="section-title">Interested in joining the choir?</h2><p class="mt-3 mb-0 text-secondary">Get in touch with the choir to learn about membership and the next steps.</p></div>
                <div class="col-lg-4 text-lg-end"><a class="btn btn-choir" href="{{ route('membership.create') }}">Apply to join</a></div>
            </div>
        </div>
    </section>
@endsection
