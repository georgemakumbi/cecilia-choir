<?php

namespace Tests\Unit;

use App\Models\Video;
use PHPUnit\Framework\TestCase;

class VideoEmbedUrlTest extends TestCase
{
    public function test_valid_youtube_id_creates_a_privacy_enhanced_embed_url(): void
    {
        $video = new Video([
            'source' => 'youtube',
            'youtube_video_id' => 'a1b2c3d4e5F',
        ]);

        $this->assertSame('https://www.youtube-nocookie.com/embed/a1b2c3d4e5F', $video->youtubeEmbedUrl());
    }

    public function test_untrusted_youtube_input_cannot_become_an_embed_url(): void
    {
        $video = new Video([
            'source' => 'youtube',
            'youtube_video_id' => 'https://example.com/frame',
        ]);

        $this->assertNull($video->youtubeEmbedUrl());
    }
}
