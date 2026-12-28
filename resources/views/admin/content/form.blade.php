@extends('layouts.admin')

@section('title', ($item ? 'Edit ' : 'Add ').str($module)->singular())

@section('content')
    <div class="admin-page-heading"><div><h1>{{ $item ? 'Edit' : 'Add' }} {{ str($module)->singular() }}</h1><p>Changes to published content appear on the public website.</p></div><a class="btn admin-secondary" href="{{ route('admin.content.index', $module) }}">Back to {{ $module }}</a></div>
    <form class="admin-form-section" method="POST" enctype="multipart/form-data" action="{{ $item ? route('admin.content.update', [$module, $item->id]) : route('admin.content.store', $module) }}">
        @csrf @if ($item) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label" for="title">Title</label><input class="form-control" id="title" name="title" value="{{ old('title', $item?->title) }}" required></div>
            <div class="col-md-4"><label class="form-label" for="slug">URL slug</label><input class="form-control" id="slug" name="slug" value="{{ old('slug', $item?->slug) }}" pattern="[A-Za-z0-9_-]+" required></div>
            @if (in_array($module, ['albums', 'songs', 'videos', 'galleries']))<div class="col-12"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $item?->description) }}</textarea></div>@endif
            @if ($module === 'albums')
                <div class="col-md-3"><label class="form-label" for="release_year">Release year</label><input class="form-control" type="number" id="release_year" name="release_year" min="1800" max="2200" value="{{ old('release_year', $item?->release_year) }}"></div>
                <div class="col-md-3"><label class="form-label" for="sort_order">Sort order</label><input class="form-control" type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $item?->sort_order ?? 0) }}"></div>
                <div class="col-md-6"><label class="form-label" for="artwork">Album artwork</label><input class="form-control" type="file" id="artwork" name="artwork" accept="image/*">@if ($item?->artwork_path)<small>Current artwork: {{ basename($item->artwork_path) }}</small>@endif</div>
            @elseif ($module === 'songs')
                <div class="col-md-4"><label class="form-label" for="album_id">Album</label><select class="form-select" id="album_id" name="album_id"><option value="">Standalone song</option>@foreach ($options['albums'] as $id => $title)<option value="{{ $id }}" @selected(old('album_id', $item?->album_id) == $id)>{{ $title }}</option>@endforeach</select></div>
                <div class="col-md-2"><label class="form-label" for="track_number">Track number</label><input class="form-control" type="number" id="track_number" name="track_number" min="1" value="{{ old('track_number', $item?->track_number) }}"></div>
                <div class="col-md-2"><label class="form-label" for="duration_seconds">Duration (seconds)</label><input class="form-control" type="number" id="duration_seconds" name="duration_seconds" min="1" value="{{ old('duration_seconds', $item?->duration_seconds) }}"></div>
                <div class="col-md-4"><label class="form-label" for="audio">Audio file</label><input class="form-control" type="file" id="audio" name="audio" accept=".mp3,.wav,.ogg,.m4a">@if ($item?->audio_path)<small>Audio file is uploaded.</small>@endif</div>
            @elseif ($module === 'videos')
                <div class="col-md-3"><label class="form-label" for="source">Video source</label><select class="form-select" id="source" name="source"><option value="youtube" @selected(old('source', $item?->source ?? 'youtube') === 'youtube')>YouTube</option><option value="upload" @selected(old('source', $item?->source) === 'upload')>Uploaded video</option></select></div>
                <div class="col-md-5" data-video-source="youtube"><label class="form-label" for="youtube_url">YouTube URL</label><input class="form-control" type="url" id="youtube_url" name="youtube_url" value="{{ old('youtube_url', $item?->youtube_video_id ? 'https://youtu.be/'.$item->youtube_video_id : '') }}" placeholder="https://youtu.be/..."></div>
                <div class="col-md-4" data-video-source="upload"><label class="form-label" for="video">Video file (up to 50 MB)</label><input class="form-control" type="file" id="video" name="video" accept="video/mp4,video/quicktime,video/webm">@if ($item?->video_path)<small>Current video: {{ basename($item->video_path) }}</small>@else<small class="text-secondary">Required when source is Uploaded video.</small>@endif</div>
                <div class="col-md-6"><label class="form-label" for="thumbnail">Thumbnail</label><input class="form-control" type="file" id="thumbnail" name="thumbnail" accept="image/*">@if ($item?->thumbnail_path)<small>Current thumbnail: {{ basename($item->thumbnail_path) }}</small>@endif</div>
            @elseif ($module === 'events')
                <div class="col-md-6"><label class="form-label" for="venue">Venue</label><input class="form-control" id="venue" name="venue" value="{{ old('venue', $item?->venue) }}" required></div>
                <div class="col-md-3"><label class="form-label" for="starts_at">Starts at</label><input class="form-control" type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $item?->starts_at?->format('Y-m-d\\TH:i')) }}" required></div>
                <div class="col-md-3"><label class="form-label" for="ends_at">Ends at</label><input class="form-control" type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $item?->ends_at?->format('Y-m-d\\TH:i')) }}"></div>
                <div class="col-12"><label class="form-label" for="address">Address</label><input class="form-control" id="address" name="address" value="{{ old('address', $item?->address) }}"></div>
                <div class="col-md-6"><label class="form-label" for="poster">Event poster</label><input class="form-control" type="file" id="poster" name="poster" accept="image/*">@if ($item?->poster_path)<small class="d-block">Current poster: {{ basename($item->poster_path) }}</small><img class="img-fluid rounded mt-2" src="{{ Storage::disk('public')->url($item->poster_path) }}" alt="Current poster for {{ $item->title }}" style="max-height: 240px;">@endif</div>
                <div class="col-md-6"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $item?->description) }}</textarea></div>
            @elseif ($module === 'announcements')
                <div class="col-md-4"><label class="form-label" for="category">Category</label><input class="form-control" id="category" name="category" value="{{ old('category', $item?->category) }}"></div>
                <div class="col-md-8"><label class="form-label" for="image">Announcement image</label><input class="form-control" type="file" id="image" name="image" accept="image/*">@if ($item?->image_path)<small>Current image: {{ basename($item->image_path) }}</small>@endif</div>
                <div class="col-12"><label class="form-label" for="body">Announcement</label><textarea class="form-control" id="body" name="body" rows="8" required>{{ old('body', $item?->body) }}</textarea></div>
            @elseif ($module === 'galleries')
                <div class="col-md-6"><label class="form-label" for="event_id">Related event</label><select class="form-select" id="event_id" name="event_id"><option value="">No event</option>@foreach ($options['events'] as $id => $title)<option value="{{ $id }}" @selected(old('event_id', $item?->event_id) == $id)>{{ $title }}</option>@endforeach</select></div>
            @endif
            <div class="col-md-6 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="published" name="published" value="1" @checked(old('published', (bool) $item?->published_at))><label class="form-check-label" for="published">Published on the public website</label></div></div>
            <div class="col-md-6"><label class="form-label" for="published_at">Publication date and time <span class="fw-normal text-secondary">(optional; future dates schedule)</span></label><input class="form-control" type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $item?->published_at?->format('Y-m-d\\TH:i')) }}"></div>
            <div class="col-12 d-flex gap-2"><button class="btn admin-primary">{{ $item ? 'Save changes' : 'Create content' }}</button>@if ($item)<button class="btn btn-outline-danger" type="submit" form="delete-content">Delete</button>@endif</div>
        </div>
    </form>
    @if ($item && $module === 'galleries')
        <section class="admin-form-section mt-4"><h2>Gallery images</h2>
            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.content.gallery-images.store', $item->id) }}">@csrf
                <label class="form-label" for="images">Add photos (up to 20 per upload)</label><input class="form-control mb-3" type="file" id="images" name="images[]" accept="image/*" multiple required>
                <button class="btn admin-primary">Upload photos</button>
            </form>
            <div class="row g-3 mt-2">
                @foreach ($options['images'] as $image)
                    <div class="col-12 col-md-6">
                        <img class="img-fluid rounded mb-2" src="{{ Storage::disk('public')->url($image->image_path) }}" alt="{{ $image->alt_text }}">
                        <form class="row g-2" method="POST" action="{{ route('admin.content.gallery-images.update', $image->id) }}">
                            @csrf @method('PATCH')
                            <div class="col-md-6"><label class="form-label" for="caption-{{ $image->id }}">Caption</label><input class="form-control" id="caption-{{ $image->id }}" name="caption" value="{{ $image->caption }}"></div>
                            <div class="col-md-6"><label class="form-label" for="alt-{{ $image->id }}">Alt text</label><input class="form-control" id="alt-{{ $image->id }}" name="alt_text" value="{{ $image->alt_text }}" required></div>
                            <div class="col-md-6"><label class="form-label" for="order-{{ $image->id }}">Display order</label><input class="form-control" type="number" id="order-{{ $image->id }}" name="sort_order" min="0" value="{{ $image->sort_order }}" required></div>
                            <div class="col-md-6 d-flex align-items-end gap-2">
                                <button class="btn btn-sm admin-primary" type="submit">Save image</button>
                                <button class="btn btn-sm btn-outline-danger" type="submit" form="delete-image-{{ $image->id }}">Remove</button>
                            </div>
                        </form>
                        <form id="delete-image-{{ $image->id }}" method="POST" action="{{ route('admin.content.gallery-images.destroy', $image->id) }}" onsubmit="return confirm('Remove this image from the gallery?');">@csrf @method('DELETE')</form>
                    </div>
                @endforeach
            </div>
            @if ($options['trashedImages']->isNotEmpty())
                <hr class="my-4">
                <h3 class="h6 text-secondary mb-3">Removed photos (recycle bin)</h3>
                <div class="row g-3">
                    @foreach ($options['trashedImages'] as $image)
                        <div class="col-12 col-md-6">
                            <img class="img-fluid rounded mb-2 opacity-75" src="{{ Storage::disk('public')->url($image->image_path) }}" alt="{{ $image->alt_text }}">
                            <div class="d-flex gap-2">
                                <form method="POST" action="{{ route('admin.content.gallery-images.restore', $image->id) }}">@csrf<button class="btn btn-sm admin-secondary" type="submit">Restore</button></form>
                                <form method="POST" action="{{ route('admin.content.gallery-images.force-destroy', $image->id) }}" onsubmit="return confirm('Permanently delete this photo file?');">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Delete permanently</button></form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
    @if ($item)<form id="delete-content" method="POST" action="{{ route('admin.content.destroy', [$module, $item->id]) }}" onsubmit="return confirm('Move this item to the recycle bin?');">@csrf @method('DELETE')</form>@endif
    @if ($module === 'videos')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const sourceSelect = document.getElementById('source');
                if (!sourceSelect) return;
                const toggleVideoSource = () => {
                    const selected = sourceSelect.value;
                    document.querySelectorAll('[data-video-source]').forEach((group) => {
                        const isMatch = group.dataset.videoSource === selected;
                        group.classList.toggle('d-none', !isMatch);
                        group.querySelectorAll('input').forEach((input) => { input.disabled = !isMatch; });
                    });
                };
                sourceSelect.addEventListener('change', toggleVideoSource);
                toggleVideoSource();
            });
        </script>
    @endif
@endsection
