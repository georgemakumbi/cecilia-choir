<?php

namespace Database\Factories;

use App\Models\Member;
use App\Models\MembershipApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'membership_application_id' => MembershipApplication::factory()->approvedWithPassedInterview(),
            'member_number' => 'SCC-'.fake()->unique()->numerify('########'),
            'full_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'gender' => fake()->randomElement(['female', 'male', 'prefer_not_to_say']),
            'date_of_birth' => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'residential_address' => fake()->address(),
            'voice_section' => fake()->randomElement(['Soprano', 'Alto', 'Tenor', 'Bass']),
            'joined_at' => today(),
            'status' => 'active',
        ];
    }
}
