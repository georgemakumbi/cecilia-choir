<?php

namespace Database\Factories;

use App\Models\InterviewAssessment;
use App\Models\MembershipApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MembershipApplication>
 */
class MembershipApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'application_number' => 'SCC-APP-'.fake()->unique()->numerify('########'),
            'full_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'gender' => fake()->randomElement(['female', 'male', 'prefer_not_to_say']),
            'date_of_birth' => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'residential_address' => fake()->address(),
            'voice_section' => fake()->randomElement(['Soprano', 'Alto', 'Tenor', 'Bass']),
            'previous_choir_experience' => fake()->paragraph(),
            'musical_skills' => fake()->sentence(),
            'reason_for_joining' => fake()->paragraph(),
            'privacy_consented_at' => now(),
            'status' => 'pending',
        ];
    }

    public function approvedWithPassedInterview(): static
    {
        return $this->state(['status' => 'approved'])
            ->has(InterviewAssessment::factory()->state([
                'scheduled_at' => now()->subDay(),
                'status' => 'completed',
                'outcome' => 'passed',
                'completed_at' => now()->subDay(),
            ]), 'interviewAssessments');
    }
}
