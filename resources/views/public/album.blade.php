@extends('layouts.public')

@section('title', $album->title)
@section('description', $album->description ? Str::limit($album->description, 155) : 'Listen to '.$album->title.' by '.config('choir.name').'.')

@section('content')
    @include('public.partials.page-intro', [
        'heading' => $album->title,
        'summary' => 'Album'.($album->release_year ? ' · '.$album->release_year : '').' · '.config('choir.name'),
    ])
    <section class="page-content">
        <div class="container">
            <p class="mb-4"><a class="section-link" href="{{ route('music.index') }}"><span aria-hidden="true">←</span> Back to music</a></p>
            <div class="row g-4 align-items-start mb-5">
                <div class="col-md-4">
                    <div class="cover-art rounded overflow-hidden">
                        @if ($album->artwork_path)
                            <img src="{{ Storage::disk('public')->url($album->artwork_path) }}" alt="Cover artwork for {{ $album->title }}">
                        @else
                            <span class="cover-title">{{ $album->title }}</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-8">
                    @if ($album->description)
                        <p class="mb-0">{!! nl2br(e($album->description)) !!}</p>
                    @else
                        <p class="text-secondary mb-0">Explore the published songs from {{ $album->title }}.</p>
                    @endif
                </div>
            </div>

            <div class="section-heading"><div><p class="section-kicker">Tracklist</p><h2 class="section-title">Published songs</h2></div></div>
            @if ($album->songs->isNotEmpty())
                <div class="content-card px-4 px-md-5">
                    @foreach ($album->songs as $song)
                        <div class="song-row">
                            <div>
                                <p class="song-name">@if ($song->track_number){{ $song->track_number }}. @endif{{ $song->title }}</p>
                                <p class="song-detail">
                                    @if ($song->duration_seconds){{ sprintf('%02d:%02d', intdiv($song->duration_seconds, 60), $song->duration_seconds % 60) }}@else{{ $album->title }}@endif
                                </p>
                            </div>
                            @if ($song->audio_path)
                                <audio controls preload="none" aria-label="Play {{ $song->title }}"><source src="{{ Storage::disk('public')->url($song->audio_path) }}"></audio>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state"><p>No published tracks have been added to this album yet.</p></div>
            @endif
        </div>
    </section>
@endsection
