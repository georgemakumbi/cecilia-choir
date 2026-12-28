<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\User;
use App\Models\Video;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentManagementAndExportFixesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_editing_published_announcement_preserves_published_at_and_author(): void
    {
        $originalAuthor = User::factory()->create();
        $originalAuthor->assignRole('Events Manager');
        $editor = User::factory()->create();
        $editor->assignRole('Events Manager');

        $publishedAt = now()->subDays(10)->startOfMinute();
        $announcement = Announcement::factory()->create([
            'author_id' => $originalAuthor->id,
            'title' => 'Original Title',
            'slug' => 'original-title',
            'body' => 'Original announcement body.',
            'published_at' => $publishedAt,
        ]);

        $this->actingAs($editor)
            ->put(route('admin.content.update', ['announcements', $announcement->id]), [
                'title' => 'Updated Title',
                'slug' => 'original-title',
                'body' => 'Updated announcement body.',
                'published' => '1',
            ])
            ->assertRedirect();

        $announcement->refresh();

        $this->assertSame('Updated Title', $announcement->title);
        $this->assertSame($originalAuthor->id, $announcement->author_id);
        $this->assertSame($publishedAt->toIso8601String(), $announcement->published_at?->toIso8601String());
    }

    public function test_scheduled_content_matches_scheduled_filter_and_not_published_filter(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('Events Manager');

        Announcement::factory()->create([
            'title' => 'Published News',
            'slug' => 'published-news',
            'published_at' => now()->subDay(),
        ]);
        Announcement::factory()->create([
            'title' => 'Future News',
            'slug' => 'future-news',
            'published_at' => now()->addDays(5),
        ]);

        $this->actingAs($manager)
            ->get(route('admin.content.index', ['module' => 'announcements', 'status' => 'published']))
            ->assertOk()
            ->assertSee('Published News')
            ->assertDontSee('Future News');

        $this->actingAs($manager)
            ->get(route('admin.content.index', ['module' => 'announcements', 'status' => 'scheduled']))
            ->assertOk()
            ->assertSee('Future News')
            ->assertDontSee('Published News');
    }

    public function test_switching_video_from_youtube_to_upload_without_file_fails_validation(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('Media Manager');

        $video = Video::factory()->create([
            'source' => 'youtube',
            'youtube_video_id' => 'dQw4w9WgXcQ',
            'video_path' => null,
        ]);

        $this->actingAs($manager)
            ->from(route('admin.content.edit', ['videos', $video->id]))
            ->put(route('admin.content.update', ['videos', $video->id]), [
                'title' => $video->title,
                'slug' => $video->slug,
                'source' => 'upload',
            ])
            ->assertRedirect(route('admin.content.edit', ['videos', $video->id]))
            ->assertSessionHasErrors('video');

        $video->refresh();
        $this->assertSame('youtube', $video->source);
        $this->assertSame('dQw4w9WgXcQ', $video->youtube_video_id);
    }

    public function test_event_edit_page_shows_current_poster_preview(): void
    {
        Storage::fake('public');
        $manager = User::factory()->create();
        $manager->assignRole('Events Manager');
        $posterPath = 'event-posters/current-poster.png';
        Storage::disk('public')->put($posterPath, 'image-bytes');
        $event = Event::factory()->create(['poster_path' => $posterPath]);

        $this->actingAs($manager)
            ->get(route('admin.content.edit', ['events', $event->id]))
            ->assertOk()
            ->assertSee('Current poster: current-poster.png')
            ->assertSee('src="'.Storage::disk('public')->url($posterPath).'"', false)
            ->assertSee('alt="Current poster for '.$event->title.'"', false);
    }

    public function test_soft_deleting_gallery_image_keeps_file_and_form_markup_has_separate_forms(): void
    {
        Storage::fake('public');
        $manager = User::factory()->create();
        $manager->assignRole('Media Manager');

        $gallery = Gallery::factory()->create();
        Storage::disk('public')->put('galleries/sample.jpg', 'image-bytes');
        $image = GalleryImage::factory()->create([
            'gallery_id' => $gallery->id,
            'image_path' => 'galleries/sample.jpg',
            'alt_text' => 'Choir photo',
        ]);

        $html = $this->actingAs($manager)
            ->get(route('admin.content.edit', ['galleries', $gallery->id]))
            ->assertOk()
            ->assertSee('id="delete-image-'.$image->id.'"', false)
            ->assertSee('form="delete-image-'.$image->id.'"', false)
            ->getContent();

        $this->assertMatchesRegularExpression(
            '/<form[^>]*gallery-images\/'.$image->id.'[^>]*>.*?<\/form>\s*<form[^>]*id="delete-image-'.$image->id.'"/s',
            $html,
        );

        $this->delete(route('admin.content.gallery-images.destroy', $image->id))
            ->assertRedirect();

        $this->assertSoftDeleted('gallery_images', ['id' => $image->id]);
        Storage::disk('public')->assertExists('galleries/sample.jpg');
    }

    public function test_csv_exports_record_audit_log_entries(): void
    {
        $administrator = User::factory()->create();
        $administrator->assignRole('Choir Administrator');

        $application = MembershipApplication::factory()->create(['status' => 'approved']);
        Member::factory()->create([
            'membership_application_id' => $application->id,
            'status' => 'active',
        ]);

        $this->actingAs($administrator)
            ->get(route('admin.reports.members', ['status' => 'active']))
            ->assertOk()
            ->streamedContent();

        $this->actingAs($administrator)
            ->get(route('admin.reports.applications', ['status' => 'approved']))
            ->assertOk()
            ->streamedContent();

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $administrator->id,
            'action' => 'report.members_exported',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $administrator->id,
            'action' => 'report.applications_exported',
        ]);
    }

    public function test_songs_tab_highlights_independently_of_albums_tab(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('Media Manager');

        $this->actingAs($manager)
            ->get(route('admin.content.index', 'songs'))
            ->assertOk()
            ->assertSee('btn btn-sm admin-secondary" href="'.route('admin.content.index', 'albums').'"', false)
            ->assertSee('btn btn-sm admin-primary" href="'.route('admin.content.index', 'songs').'"', false);
    }
}
