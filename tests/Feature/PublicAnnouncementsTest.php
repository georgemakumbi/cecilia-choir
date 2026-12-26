<?php

namespace Tests\Feature;

use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicAnnouncementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_published_announcements_are_visible_to_visitors(): void
    {
        Announcement::factory()->create([
            'title' => 'Rehearsal schedule update',
            'published_at' => now()->subMinute(),
        ]);
        Announcement::factory()->create([
            'title' => 'Unpublished leadership note',
            'published_at' => null,
        ]);

        $this->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Rehearsal schedule update')
            ->assertDontSee('Unpublished leadership note');
    }
}
