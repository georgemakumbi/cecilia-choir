<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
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
            'description' => fake()->paragraphs(2, true),
            'venue' => fake()->city(),
            'address' => fake()->address(),
            'starts_at' => fake()->dateTimeBetween('+1 week', '+6 months'),
            'ends_at' => fake()->dateTimeBetween('+6 months', '+7 months'),
            'poster_path' => null,
            'published_at' => now(),
        ];
    }
}
