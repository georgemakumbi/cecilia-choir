<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentRecycleBinTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_trashed_content_can_be_viewed_restored_and_permanently_deleted_with_media(): void
    {
        Storage::fake('public');
        $manager = User::factory()->create();
        $manager->assignRole('Events Manager');

        Storage::disk('public')->put('announcements/banner.jpg', 'img');
        $announcement = Announcement::factory()->create([
            'title' => 'Trashed Announcement',
            'image_path' => 'announcements/banner.jpg',
        ]);
        $announcement->delete();

        $this->actingAs($manager)
            ->get(route('admin.content.index', ['module' => 'announcements', 'status' => 'trashed']))
            ->assertOk()
            ->assertSee('Trashed Announcement');

        $this->post(route('admin.content.restore', ['announcements', $announcement->id]))
            ->assertRedirect(route('admin.content.index', ['module' => 'announcements', 'status' => 'trashed']));

        $this->assertNotSoftDeleted('announcements', ['id' => $announcement->id]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $manager->id,
            'action' => 'content.restored',
            'auditable_id' => $announcement->id,
        ]);

        $announcement->delete();
        $this->delete(route('admin.content.force-destroy', ['announcements', $announcement->id]))
            ->assertRedirect(route('admin.content.index', ['module' => 'announcements', 'status' => 'trashed']));

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
        Storage::disk('public')->assertMissing('announcements/banner.jpg');
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $manager->id,
            'action' => 'content.permanently_deleted',
            'auditable_id' => $announcement->id,
        ]);
    }

    public function test_gallery_image_can_be_restored_and_permanently_deleted_cleaning_storage(): void
    {
        Storage::fake('public');
        $manager = User::factory()->create();
        $manager->assignRole('Media Manager');

        $gallery = Gallery::factory()->create();
        Storage::disk('public')->put('galleries/photo.jpg', 'img');
        $image = GalleryImage::factory()->create([
            'gallery_id' => $gallery->id,
            'image_path' => 'galleries/photo.jpg',
        ]);
        $image->delete();

        $this->actingAs($manager)
            ->post(route('admin.content.gallery-images.restore', $image->id))
            ->assertRedirect();

        $this->assertNotSoftDeleted('gallery_images', ['id' => $image->id]);
        Storage::disk('public')->assertExists('galleries/photo.jpg');

        $image->delete();
        $this->delete(route('admin.content.gallery-images.force-destroy', $image->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('gallery_images', ['id' => $image->id]);
        Storage::disk('public')->assertMissing('galleries/photo.jpg');
    }
}
