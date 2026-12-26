<?php

namespace App\Models;

use Database\Factories\VideoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'title', 'slug', 'description', 'source', 'youtube_video_id', 'video_path',
    'thumbnail_path', 'published_at',
])]
class Video extends Model
{
    /** @use HasFactory<VideoFactory> */
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function youtubeEmbedUrl(): ?string
    {
        if ($this->source !== 'youtube' || ! preg_match('/\A[A-Za-z0-9_-]{11}\z/', (string) $this->youtube_video_id)) {
            return null;
        }

        return 'https://www.youtube-nocookie.com/embed/'.$this->youtube_video_id;
    }

    public function uploadedVideoUrl(): ?string
    {
        if ($this->source !== 'upload' || blank($this->video_path)) {
            return null;
        }

        return Storage::disk('public')->url($this->video_path);
    }
}
