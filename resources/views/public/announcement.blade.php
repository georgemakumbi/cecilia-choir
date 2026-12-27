@extends('layouts.public')

@section('title', $announcement->title)
@section('description', Str::limit(strip_tags($announcement->body), 155))

@section('content')
    @include('public.partials.page-intro', [
        'heading' => $announcement->title,
        'summary' => $announcement->published_at->format('j F Y').($announcement->category ? ' · '.$announcement->category : ''),
    ])
    <section class="page-content">
        <div class="container">
            <p class="mb-4"><a class="section-link" href="{{ route('announcements.index') }}"><span aria-hidden="true">←</span> Back to announcements</a></p>
            <article class="about-panel mx-auto" style="max-width: 850px">
                @if ($announcement->image_path)
                    <img class="img-fluid rounded mb-4" src="{{ Storage::disk('public')->url($announcement->image_path) }}" alt="Image for {{ $announcement->title }}">
                @endif
                <div class="card-meta mb-3">
                    {{ $announcement->published_at->format('j F Y') }}
                    @if ($announcement->category) · {{ $announcement->category }} @endif
                    @if ($announcement->author) · {{ $announcement->author->name }} @endif
                </div>
                <div class="mb-0">{!! nl2br(e($announcement->body)) !!}</div>
            </article>
        </div>
    </section>
@endsection
