@extends('layouts.public')

@section('title', 'Gallery')
@section('description', 'Browse photographs from St. Cecilia Choir performances and activities.')

@section('content')
    @include('public.partials.page-intro', ['heading' => 'Gallery', 'summary' => 'Photographs and memories from the life of St. Cecilia Choir.'])
    <section class="page-content"><div class="container">
        @if ($galleries->isNotEmpty())
            <div class="d-flex flex-column gap-5">
                @foreach ($galleries as $gallery)
                    <section aria-labelledby="gallery-{{ $gallery->id }}">
                        <div class="section-heading">
                            <div>
                                <p class="section-kicker">{{ $gallery->published_at->format('j F Y') }}@if ($gallery->event && $gallery->event->published_at && $gallery->event->published_at <= now()) · <a href="{{ route('events.show', $gallery->event) }}">{{ $gallery->event->title }}</a>@endif</p>
                                <h2 class="section-title" id="gallery-{{ $gallery->id }}"><a href="{{ route('galleries.show', $gallery) }}">{{ $gallery->title }}</a></h2>
                            </div>
                            <a class="section-link" href="{{ route('galleries.show', $gallery) }}">View gallery <span aria-hidden="true">→</span></a>
                        </div>
                        @if ($gallery->description)<p class="text-secondary mb-4">{!! nl2br(e($gallery->description)) !!}</p>@endif
                        @if ($gallery->images->isNotEmpty())
                            <div class="photo-grid">
                                @foreach ($gallery->images as $image)
                                    <figure class="photo-tile m-0">
                                        <img src="{{ Storage::disk('public')->url($image->image_path) }}" alt="{{ $image->alt_text ?: $image->caption ?: $gallery->title }}" loading="lazy" data-lightbox-src="{{ Storage::disk('public')->url($image->image_path) }}" data-lightbox-caption="{{ $image->caption ?: $image->alt_text ?: $gallery->title }}" style="cursor: zoom-in;">
                                        @if ($image->caption)<figcaption>{{ $image->caption }}</figcaption>@endif
                                    </figure>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state"><p>Photographs for this gallery have not been added yet.</p></div>
                        @endif
                    </section>
                @endforeach
            </div>
            <div class="mt-5">{{ $galleries->links() }}</div>
        @else
            <div class="empty-state"><p>Published galleries will appear here.</p></div>
        @endif
    </div></section>
@endsection
