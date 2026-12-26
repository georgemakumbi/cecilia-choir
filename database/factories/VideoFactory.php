<?php

namespace Database\Factories;

use App\Models\Video;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Video>
 */
class VideoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(4, true),
            'slug' => fake()->unique()->slug(),
            'description' => fake()->paragraph(),
            'source' => 'youtube',
            'youtube_video_id' => fake()->regexify('[A-Za-z0-9_-]{11}'),
            'video_path' => null,
            'thumbnail_path' => null,
            'published_at' => now(),
        ];
    }
}
