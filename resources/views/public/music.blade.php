@extends('layouts.public')

@section('title', 'Music')
@section('description', 'Listen to published St. Cecilia Choir songs and explore our albums.')

@section('content')
    @include('public.partials.page-intro', ['heading' => 'Music', 'summary' => 'Explore songs and albums shared by St. Cecilia Choir.'])
    <section class="page-content">
        <div class="container">
            <div class="section-heading"><div><p class="section-kicker">Collections</p><h2 class="section-title">Albums</h2></div></div>
            @if ($albums->isNotEmpty())
                <div class="row g-4 mb-4">
                    @foreach ($albums as $album)
                        <div class="col-md-6 col-lg-4">
                            <article class="content-card">
                                <div class="cover-art">
                                    @if ($album->artwork_path)<img src="{{ Storage::disk('public')->url($album->artwork_path) }}" alt="Cover artwork for {{ $album->title }}">@else<span class="cover-title">{{ $album->title }}</span>@endif
                                </div>
                                <div class="content-card-body">
                                    <div class="card-meta">Album @if ($album->release_year) · {{ $album->release_year }} @endif</div>
                                    <h2><a href="{{ route('music.albums.show', $album) }}">{{ $album->title }}</a></h2>
                                    @if ($album->description)<p>{{ Str::limit($album->description, 150) }}</p>@endif
                                    <p class="mb-0">
                                        <a class="section-link" href="{{ route('music.albums.show', $album) }}">
                                            {{ $album->songs->isNotEmpty() ? $album->songs->count().' published '.Str::plural('track', $album->songs->count()) : 'View album' }}
                                            <span aria-hidden="true">→</span>
                                        </a>
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                {{ $albums->links() }}
            @else
                <div class="empty-state mb-5"><p>Albums will appear here when they are published.</p></div>
            @endif

            <div class="section-heading mt-5"><div><p class="section-kicker">Listen</p><h2 class="section-title">Songs</h2></div></div>
            @if ($songs->isNotEmpty())
                <div class="content-card px-4 px-md-5">
                    @foreach ($songs as $song)
                        <div class="song-row">
                                <div><p class="song-name">{{ $song->title }}</p><p class="song-detail">{{ $song->album?->title ?? 'St. Cecilia Choir' }} @if ($song->duration_seconds) · {{ sprintf('%02d:%02d', intdiv($song->duration_seconds, 60), $song->duration_seconds % 60) }} @endif</p></div>
                            @if ($song->audio_path)<audio controls preload="none" aria-label="Play {{ $song->title }}"><source src="{{ Storage::disk('public')->url($song->audio_path) }}"></audio>@endif
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">{{ $songs->links() }}</div>
            @else
                <div class="empty-state"><p>Songs will appear here when they are published.</p></div>
            @endif
        </div>
    </section>
@endsection
