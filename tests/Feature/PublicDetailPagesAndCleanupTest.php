<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\Song;
use App\Services\YoutubeUrlParser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicDetailPagesAndCleanupTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_detail_pages_render_and_draft_or_scheduled_items_return_404(): void
    {
        $album = Album::factory()->create(['slug' => 'harmony-album', 'published_at' => now()->subDay()]);
        Song::factory()->create([
            'album_id' => $album->id,
            'title' => 'Opening Hymn',
            'track_number' => 1,
            'published_at' => now()->subDay(),
        ]);
        Song::factory()->create([
            'album_id' => $album->id,
            'title' => 'Hidden Draft Track',
            'published_at' => null,
        ]);

        $this->get(route('music.albums.show', $album))
            ->assertOk()
            ->assertSee($album->title)
            ->assertSee('Opening Hymn')
            ->assertDontSee('Hidden Draft Track');

        $draftAlbum = Album::factory()->create(['slug' => 'draft-album', 'published_at' => null]);
        $this->get(route('music.albums.show', $draftAlbum))->assertNotFound();

        $event = Event::factory()->create([
            'slug' => 'christmas-concert',
            'starts_at' => now()->subDays(5),
            'ends_at' => now()->subDays(5)->addHours(2),
            'description' => "Line one\nLine two",
            'published_at' => now()->subDays(10),
        ]);
        $gallery = Gallery::factory()->create([
            'slug' => 'christmas-photos',
            'event_id' => $event->id,
            'published_at' => now()->subDays(2),
        ]);
        GalleryImage::factory()->create([
            'gallery_id' => $gallery->id,
            'caption' => 'Choir on stage',
        ]);

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Line one<br />', false)
            ->assertSee($event->ends_at->format('g:i A'))
            ->assertSee($gallery->title);

        $this->get(route('events.index'))
            ->assertOk()
            ->assertSee('Photos: '.$gallery->title);

        $this->get(route('galleries.show', $gallery))
            ->assertOk()
            ->assertSee('data-lightbox-src=', false)
            ->assertSee('View event: '.$event->title);

        $futureAnnouncement = Announcement::factory()->create([
            'slug' => 'future-news',
            'published_at' => now()->addDay(),
        ]);
        $this->get(route('announcements.show', $futureAnnouncement))->assertNotFound();

        $announcement = Announcement::factory()->create([
            'slug' => 'choir-news',
            'body' => "First paragraph\nSecond paragraph",
            'published_at' => now()->subDay(),
        ]);
        $this->get(route('announcements.show', $announcement))
            ->assertOk()
            ->assertSee('First paragraph<br />', false);
    }

    public function test_homepage_shows_songs_even_when_albums_exist_and_uses_configured_location(): void
    {
        config()->set('choir.location', 'Entebbe, Uganda');

        Album::factory()->create(['title' => 'Featured Album', 'published_at' => now()->subDay()]);
        Song::factory()->create([
            'album_id' => null,
            'title' => 'Standalone Anthem',
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Featured Album')
            ->assertSee('Standalone Anthem')
            ->assertSee('Entebbe, Uganda');
    }

    public function test_youtube_url_parser_supports_standard_short_embed_shorts_and_live_urls(): void
    {
        $parser = new YoutubeUrlParser;

        $this->assertSame('dQw4w9WgXcQ', $parser->extractId('https://www.youtube.com/watch?v=dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', $parser->extractId('https://youtu.be/dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', $parser->extractId('https://www.youtube.com/embed/dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', $parser->extractId('https://youtube.com/shorts/dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', $parser->extractId('https://www.youtube.com/live/dQw4w9WgXcQ'));
        $this->assertNull($parser->extractId('https://vimeo.com/123456789'));
        $this->assertFalse($parser->isValid('https://youtube.com/watch?v=bad'));
    }
}
