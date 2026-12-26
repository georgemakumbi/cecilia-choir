<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Song;
use App\Models\Video;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'albums' => $this->published(Album::query())->with(['songs' => fn (Builder $query): Builder => $this->published($query)])
                ->latest('published_at')->limit(3)->get(),
            'songs' => $this->published(Song::query())->with('album')->latest('published_at')->limit(4)->get(),
            'videos' => $this->published(Video::query())->latest('published_at')->limit(2)->get(),
            'events' => Event::query()->whereNotNull('published_at')->where('published_at', '<=', now())
                ->where('starts_at', '>=', now())->orderBy('starts_at')->limit(3)->get(),
            'announcements' => $this->published(Announcement::query())->latest('published_at')->limit(3)->get(),
            'galleries' => $this->published(Gallery::query())
                ->with(['images' => fn (Builder $query): Builder => $query->limit(4)])
                ->latest('published_at')->limit(2)->get(),
        ]);
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function music(): View
    {
        return view('public.music', [
            'albums' => $this->published(Album::query())->with(['songs' => fn (Builder $query): Builder => $this->published($query)])
                ->latest('published_at')->paginate(9, ['*'], 'albums_page'),
            'songs' => $this->published(Song::query())->with('album')->latest('published_at')->paginate(12, ['*'], 'songs_page'),
        ]);
    }

    public function videos(): View
    {
        return view('public.videos', [
            'videos' => $this->published(Video::query())->latest('published_at')->paginate(9),
        ]);
    }

    public function events(): View
    {
        return view('public.events', [
            'upcomingEvents' => Event::query()->whereNotNull('published_at')->where('published_at', '<=', now())
                ->where('starts_at', '>=', now())->orderBy('starts_at')->paginate(9, ['*'], 'upcoming_page'),
            'pastEvents' => Event::query()->whereNotNull('published_at')->where('published_at', '<=', now())
                ->where('starts_at', '<', now())->latest('starts_at')->paginate(9, ['*'], 'past_page'),
        ]);
    }

    public function announcements(): View
    {
        return view('public.announcements', [
            'announcements' => $this->published(Announcement::query())->latest('published_at')->paginate(12),
        ]);
    }

    public function galleries(): View
    {
        return view('public.galleries', [
            'galleries' => $this->published(Gallery::query())->with('images')->latest('published_at')->paginate(9),
        ]);
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    private function published(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }
}
