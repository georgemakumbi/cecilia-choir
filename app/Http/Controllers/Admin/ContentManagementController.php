<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveManagedContentRequest;
use App\Models\Album;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\Song;
use App\Models\Video;
use App\Services\AuditLogger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContentManagementController extends Controller
{
    /** @var array<string, class-string<Model>> */
    private const MODELS = [
        'albums' => Album::class, 'songs' => Song::class, 'videos' => Video::class,
        'events' => Event::class, 'announcements' => Announcement::class, 'galleries' => Gallery::class,
    ];

    /** @var array<string, string> */
    private const PERMISSIONS = [
        'albums' => 'music.manage', 'songs' => 'music.manage', 'videos' => 'videos.manage',
        'events' => 'events.manage', 'announcements' => 'announcements.manage', 'galleries' => 'galleries.manage',
    ];

    public function index(Request $request, string $module): View
    {
        $this->authorizeModule($module);
        $query = $this->model($module)::query();
        if ($request->filled('search')) {
            $search = trim((string) $request->query('search'));
            $query->where(fn ($builder) => $builder->where('title', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%"));
        }
        if ($request->query('status') === 'published') {
            $query->whereNotNull('published_at');
        } elseif ($request->query('status') === 'draft') {
            $query->whereNull('published_at');
        }

        return view('admin.content.index', ['module' => $module, 'items' => $query->latest()->paginate(15)->withQueryString()]);
    }

    public function create(string $module): View
    {
        $this->authorizeModule($module);

        return view('admin.content.form', ['module' => $module, 'item' => null, 'options' => $this->options($module)]);
    }

    public function store(SaveManagedContentRequest $request, string $module, AuditLogger $audit): RedirectResponse
    {
        $item = $this->model($module)::query()->create($this->attributes($request, $module));
        $this->saveUploads($request, $module, $item);
        $audit->record('content.created', $request->user(), $item, [], ['title' => $item->title, 'published_at' => $item->published_at]);

        return redirect()->route('admin.content.edit', [$module, $item->getKey()])->with('status', 'Content created.');
    }

    public function edit(string $module, int $id): View
    {
        $this->authorizeModule($module);
        $item = $this->model($module)::query()->findOrFail($id);

        return view('admin.content.form', ['module' => $module, 'item' => $item, 'options' => $this->options($module, $item)]);
    }

    public function update(SaveManagedContentRequest $request, string $module, int $id, AuditLogger $audit): RedirectResponse
    {
        $item = $this->model($module)::query()->findOrFail($id);
        $previousVideoPath = $module === 'videos' ? $item->video_path : null;
        $oldValues = ['title' => $item->title, 'published_at' => $item->published_at];
        $item->update($this->attributes($request, $module));
        $this->saveUploads($request, $module, $item);
        if ($module === 'videos' && $request->input('source') === 'youtube' && $previousVideoPath) {
            Storage::disk('public')->delete($previousVideoPath);
        }
        $audit->record('content.updated', $request->user(), $item, $oldValues, [
            'title' => $item->title,
            'published_at' => $item->published_at,
        ]);

        return back()->with('status', 'Content updated.');
    }

    public function destroy(Request $request, string $module, int $id, AuditLogger $audit): RedirectResponse
    {
        $this->authorizeModule($module);
        $item = $this->model($module)::query()->findOrFail($id);
        $audit->record('content.deleted', $request->user(), $item, ['title' => $item->title]);
        $item->delete();

        return redirect()->route('admin.content.index', $module)->with('status', 'Content moved to the recycle bin.');
    }

    public function storeGalleryImages(Request $request, int $id, AuditLogger $audit): RedirectResponse
    {
        abort_unless($request->user()?->can('galleries.manage'), 403);
        $data = $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:20'], 'images.*' => ['required', 'image', 'max:5120'],
            'captions' => ['nullable', 'array'], 'captions.*' => ['nullable', 'string', 'max:255'],
            'alt_texts' => ['nullable', 'array'], 'alt_texts.*' => ['nullable', 'string', 'max:255'],
        ]);
        $gallery = Gallery::query()->findOrFail($id);
        foreach ($data['images'] as $index => $image) {
            $galleryImage = $gallery->images()->create([
                'image_path' => $image->store('galleries', 'public'),
                'caption' => $data['captions'][$index] ?? null,
                'alt_text' => $data['alt_texts'][$index] ?? ($data['captions'][$index] ?? null),
                'sort_order' => (int) $gallery->images()->max('sort_order') + 1,
            ]);
            $audit->record('gallery_image.created', $request->user(), $galleryImage, [], ['gallery_id' => $gallery->id]);
        }

        return back()->with('status', 'Gallery images uploaded.');
    }

    public function destroyGalleryImage(Request $request, int $imageId, AuditLogger $audit): RedirectResponse
    {
        abort_unless($request->user()?->can('galleries.manage'), 403);
        $image = GalleryImage::query()->findOrFail($imageId);
        $audit->record('gallery_image.deleted', $request->user(), $image, ['gallery_id' => $image->gallery_id]);
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('status', 'Gallery image removed.');
    }

    public function updateGalleryImage(Request $request, int $imageId, AuditLogger $audit): RedirectResponse
    {
        abort_unless($request->user()?->can('galleries.manage'), 403);
        $data = $request->validate([
            'caption' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['required', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);
        $image = GalleryImage::query()->findOrFail($imageId);
        $oldValues = $image->only(['caption', 'alt_text', 'sort_order']);
        $image->update($data);
        $audit->record('gallery_image.updated', $request->user(), $image, $oldValues, $image->only(['caption', 'alt_text', 'sort_order']));

        return back()->with('status', 'Gallery image details updated.');
    }

    private function authorizeModule(string $module): void
    {
        abort_unless(isset(self::PERMISSIONS[$module]), 404);
        abort_unless(request()->user()?->can(self::PERMISSIONS[$module]), 403);
    }

    /** @return class-string<Model> */
    private function model(string $module): string
    {
        abort_unless(isset(self::MODELS[$module]), 404);

        return self::MODELS[$module];
    }

    /** @return array<string, mixed> */
    private function attributes(SaveManagedContentRequest $request, string $module): array
    {
        $data = $request->safe()->except(['artwork', 'audio', 'video', 'thumbnail', 'poster', 'image', 'youtube_url', 'published']);
        $data['published_at'] = $request->boolean('published') ? ($request->input('published_at') ?: now()) : null;
        if ($module === 'announcements') {
            $data['author_id'] = $request->user()->id;
        }
        if ($module === 'videos') {
            $source = $request->string('source')->toString();
            $data['source'] = $source;
            $data['youtube_video_id'] = $source === 'youtube' ? $this->youtubeId((string) $request->input('youtube_url')) : null;
            if ($source === 'youtube') {
                $data['video_path'] = null;
            }
        }

        return $data;
    }

    private function saveUploads(SaveManagedContentRequest $request, string $module, Model $item): void
    {
        $fields = match ($module) {
            'albums' => ['artwork' => 'artwork_path', 'disk' => 'album-artwork'],
            'songs' => ['audio' => 'audio_path', 'disk' => 'songs'],
            'videos' => ['video' => 'video_path', 'thumbnail' => 'thumbnail_path', 'disk' => 'videos'],
            'events' => ['poster' => 'poster_path', 'disk' => 'event-posters'],
            'announcements' => ['image' => 'image_path', 'disk' => 'announcements'],
            default => [],
        };
        foreach ($fields as $input => $column) {
            if ($input === 'disk' || ! $request->hasFile($input)) {
                continue;
            }
            $oldPath = $item->{$column};
            $item->update([$column => $request->file($input)->store($fields['disk'], 'public')]);
            if ($oldPath) {
                Storage::disk('public')->delete($oldPath);
            }
        }
    }

    private function youtubeId(string $url): ?string
    {
        $parts = parse_url($url);
        if (! is_array($parts) || ! isset($parts['host'])) {
            return null;
        }
        $host = strtolower($parts['host']);
        $id = null;
        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $id = trim((string) ($parts['path'] ?? ''), '/');
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'], true)) {
            parse_str($parts['query'] ?? '', $query);
            $id = $query['v'] ?? null;
            if (($parts['path'] ?? '') !== '/watch' && preg_match('~\A/(?:embed|shorts)/([A-Za-z0-9_-]{11})\z~', $parts['path'] ?? '', $matches)) {
                $id = $matches[1];
            }
        }

        return is_string($id) && preg_match('/\A[A-Za-z0-9_-]{11}\z/', $id) ? $id : null;
    }

    /** @return array<string, mixed> */
    private function options(string $module, ?Model $item = null): array
    {
        return [
            'albums' => Album::query()->orderBy('title')->pluck('title', 'id'),
            'events' => Event::query()->orderByDesc('starts_at')->pluck('title', 'id'),
            'images' => $module === 'galleries' && $item instanceof Gallery ? $item->images : collect(),
        ];
    }
}
