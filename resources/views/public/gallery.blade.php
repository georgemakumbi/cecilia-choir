@extends('layouts.public')

@section('title', $gallery->title)
@section('description', $gallery->description ? Str::limit($gallery->description, 155) : 'Browse photographs from '.$gallery->title.'.')

@section('content')
    @include('public.partials.page-intro', [
        'heading' => $gallery->title,
        'summary' => $gallery->published_at->format('j F Y').($gallery->event && $gallery->event->published_at && $gallery->event->published_at->isPast() ? ' · '.$gallery->event->title : ''),
    ])
    <section class="page-content">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <a class="section-link" href="{{ route('galleries.index') }}"><span aria-hidden="true">←</span> Back to gallery</a>
                @if ($gallery->event && $gallery->event->published_at && $gallery->event->published_at <= now())
                    <a class="section-link" href="{{ route('events.show', $gallery->event) }}">View event: {{ $gallery->event->title }} <span aria-hidden="true">→</span></a>
                @endif
            </div>
            @if ($gallery->description)
                <p class="text-secondary mb-4">{!! nl2br(e($gallery->description)) !!}</p>
            @endif
            @if ($gallery->images->isNotEmpty())
                <div class="photo-grid">
                    @foreach ($gallery->images as $image)
                        <figure class="photo-tile m-0">
                            <img src="{{ Storage::disk('public')->url($image->image_path) }}"
                                 alt="{{ $image->alt_text ?: $image->caption ?: $gallery->title }}"
                                 loading="lazy"
                                 data-lightbox-src="{{ Storage::disk('public')->url($image->image_path) }}"
                                 data-lightbox-caption="{{ $image->caption ?: $image->alt_text ?: $gallery->title }}"
                                 style="cursor: zoom-in;">
                            @if ($image->caption)<figcaption>{{ $image->caption }}</figcaption>@endif
                        </figure>
                    @endforeach
                </div>
            @else
                <div class="empty-state"><p>Photographs for this gallery have not been added yet.</p></div>
            @endif
        </div>
    </section>
@endsection
