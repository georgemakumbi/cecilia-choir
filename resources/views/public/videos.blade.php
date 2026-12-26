@extends('layouts.public')

@section('title', 'Videos')
@section('description', 'Watch published St. Cecilia Choir performances and videos.')

@section('content')
    @include('public.partials.page-intro', ['heading' => 'Videos', 'summary' => 'Performances and moments from the life of St. Cecilia Choir.'])
    <section class="page-content"><div class="container">
        @if ($videos->isNotEmpty())
            <div class="row g-4">
                @foreach ($videos as $video)
                    <div class="col-md-6 col-lg-4">
                        <article class="content-card">
                            @if ($video->youtubeEmbedUrl())
                                <div class="video-frame"><iframe src="{{ $video->youtubeEmbedUrl() }}" title="{{ $video->title }}" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>
                            @elseif ($video->uploadedVideoUrl())
                                <div class="video-frame"><video controls preload="metadata" poster="{{ $video->thumbnail_path ? Storage::disk('public')->url($video->thumbnail_path) : '' }}"><source src="{{ $video->uploadedVideoUrl() }}">Your browser does not support video playback.</video></div>
                            @elseif ($video->thumbnail_path)
                                <img class="w-100" src="{{ Storage::disk('public')->url($video->thumbnail_path) }}" alt="Thumbnail for {{ $video->title }}" loading="lazy">
                            @endif
                            <div class="content-card-body"><div class="card-meta">{{ $video->published_at->format('j F Y') }}</div><h2>{{ $video->title }}</h2>@if ($video->description)<p class="mb-0">{{ $video->description }}</p>@endif</div>
                        </article>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $videos->links() }}</div>
        @else
            <div class="empty-state"><p>Choir videos will appear here when they are published.</p></div>
        @endif
    </div></section>
@endsection
