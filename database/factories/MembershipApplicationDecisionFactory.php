<?php

namespace Database\Factories;

use App\Models\MembershipApplication;
use App\Models\MembershipApplicationDecision;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MembershipApplicationDecision>
 */
class MembershipApplicationDecisionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'membership_application_id' => MembershipApplication::factory(),
            'decided_by' => null,
            'decision' => fake()->randomElement(['approved', 'rejected']),
            'reason' => fake()->sentence(),
            'decided_at' => now(),
        ];
    }
}
