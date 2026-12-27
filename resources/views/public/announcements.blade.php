@extends('layouts.public')

@section('title', 'Announcements')
@section('description', 'Read the latest announcements and updates from St. Cecilia Choir.')

@section('content')
    @include('public.partials.page-intro', ['heading' => 'Announcements', 'summary' => 'News and updates from St. Cecilia Choir.'])
    <section class="page-content"><div class="container">
        @if ($announcements->isNotEmpty())
            <div class="row g-4">
                @foreach ($announcements as $announcement)
                    <div class="col-lg-6">
                        <article class="content-card">
                            @if ($announcement->image_path)<img class="w-100" src="{{ Storage::disk('public')->url($announcement->image_path) }}" alt="Image for {{ $announcement->title }}" loading="lazy">@endif
                            <div class="content-card-body">
                                <div class="card-meta">{{ $announcement->published_at->format('j F Y') }} @if ($announcement->category) · {{ $announcement->category }} @endif</div>
                                <h2><a href="{{ route('announcements.show', $announcement) }}">{{ $announcement->title }}</a></h2>
                                <p class="mb-0">{!! nl2br(e($announcement->body)) !!}</p>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $announcements->links() }}</div>
        @else
            <div class="empty-state"><p>Announcements will appear here when the choir publishes an update.</p></div>
        @endif
    </div></section>
@endsection
