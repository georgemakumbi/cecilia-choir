<?php

namespace Database\Factories;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author_id' => null,
            'title' => fake()->sentence(5),
            'slug' => fake()->unique()->slug(),
            'category' => fake()->randomElement(['News', 'Choir update', 'Notice']),
            'body' => fake()->paragraphs(2, true),
            'image_path' => null,
            'published_at' => now(),
        ];
    }
}
