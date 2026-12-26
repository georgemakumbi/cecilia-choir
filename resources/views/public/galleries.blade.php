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
                        <div class="section-heading"><div><p class="section-kicker">{{ $gallery->published_at->format('j F Y') }}</p><h2 class="section-title" id="gallery-{{ $gallery->id }}">{{ $gallery->title }}</h2></div></div>
                        @if ($gallery->description)<p class="text-secondary mb-4">{{ $gallery->description }}</p>@endif
                        @if ($gallery->images->isNotEmpty())
                            <div class="photo-grid">
                                @foreach ($gallery->images as $image)
                                    <figure class="photo-tile m-0">
                                        <img src="{{ Storage::disk('public')->url($image->image_path) }}" alt="{{ $image->alt_text ?: $image->caption ?: $gallery->title }}" loading="lazy">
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
