@extends('layouts.admin')

@section('title', ucfirst($module).' management')

@section('content')
    <div class="admin-page-heading">
        <div><h1>{{ ucfirst($module) }}</h1><p>Create, update, and publish choir website content.</p></div>
        <a class="btn admin-primary" href="{{ route('admin.content.create', $module) }}">Add {{ str($module)->singular() }}</a>
    </div>
    <nav class="d-flex flex-wrap gap-2 mb-4" aria-label="Content sections">
        @if (auth()->user()->can('music.manage'))<a class="btn btn-sm {{ $module === 'albums' ? 'admin-primary' : 'admin-secondary' }}" href="{{ route('admin.content.index', 'albums') }}">Albums</a><a class="btn btn-sm {{ $module === 'songs' ? 'admin-primary' : 'admin-secondary' }}" href="{{ route('admin.content.index', 'songs') }}">Songs</a>@endif
        @foreach (['videos' => 'Videos', 'events' => 'Events', 'announcements' => 'Announcements', 'galleries' => 'Galleries'] as $key => $label)
            @if (auth()->user()->can(match ($key) { 'videos' => 'videos.manage', 'events' => 'events.manage', 'announcements' => 'announcements.manage', default => 'galleries.manage' }))<a class="btn btn-sm {{ $module === $key ? 'admin-primary' : 'admin-secondary' }}" href="{{ route('admin.content.index', $key) }}">{{ $label }}</a>@endif
        @endforeach
    </nav>
    <section class="admin-card p-3 mb-4">
        <form class="row g-3 align-items-end" method="GET" action="{{ route('admin.content.index', $module) }}">
            <div class="col-md-6"><label class="form-label admin-label" for="search">Search</label><input class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Title or slug"></div>
            <div class="col-md-3"><label class="form-label admin-label" for="status">Publication</label><select class="form-select" id="status" name="status"><option value="">All content</option><option value="published" @selected(request('status') === 'published')>Published</option><option value="scheduled" @selected(request('status') === 'scheduled')>Scheduled</option><option value="draft" @selected(request('status') === 'draft')>Draft</option><option value="trashed" @selected(request('status') === 'trashed')>Recycle bin</option></select></div>
            <div class="col-md-3 d-flex gap-2"><button class="btn admin-primary">Filter</button><a class="btn admin-secondary" href="{{ route('admin.content.index', $module) }}">Clear</a></div>
        </form>
    </section>
    <section class="admin-card overflow-hidden">
        @if ($items->isNotEmpty())
            <div class="table-responsive"><table class="table admin-table"><thead><tr><th>Title</th><th>Slug</th><th>Status</th><th>Updated</th><th></th></tr></thead><tbody>
            @foreach ($items as $item)
                @if ($isTrashView)
                    <tr>
                        <td><strong>{{ $item->title }}</strong></td>
                        <td>{{ $item->slug }}</td>
                        <td><span class="admin-status status-rejected">In recycle bin</span></td>
                        <td>{{ $item->deleted_at?->format('j M Y') }}</td>
                        <td class="d-flex gap-2">
                            <form method="POST" action="{{ route('admin.content.restore', [$module, $item->id]) }}">@csrf<button class="btn btn-sm admin-secondary" type="submit">Restore</button></form>
                            <form method="POST" action="{{ route('admin.content.force-destroy', [$module, $item->id]) }}" onsubmit="return confirm('Permanently delete this item and its uploaded media?');">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Delete permanently</button></form>
                        </td>
                    </tr>
                @else
                    @php($statusLabel = $item->published_at ? ($item->published_at->isFuture() ? 'Scheduled' : 'Published') : 'Draft')
                    @php($statusClass = $item->published_at ? ($item->published_at->isFuture() ? 'status-shortlisted' : 'status-active') : '')
                    <tr><td><strong>{{ $item->title }}</strong></td><td>{{ $item->slug }}</td><td><span class="admin-status {{ $statusClass }}">{{ $statusLabel }}</span>@if ($item->published_at && $item->published_at->isFuture())<small class="d-block text-secondary">{{ $item->published_at->format('j M Y, g:i A') }}</small>@endif</td><td>{{ $item->updated_at->format('j M Y') }}</td><td><a href="{{ route('admin.content.edit', [$module, $item->id]) }}">Edit</a></td></tr>
                @endif
            @endforeach
            </tbody></table></div><div class="p-3">{{ $items->links() }}</div>
        @else<div class="admin-empty">No {{ $module }} found.</div>@endif
    </section>
@endsection
