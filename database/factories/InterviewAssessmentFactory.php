<?php

namespace Database\Factories;

use App\Models\InterviewAssessment;
use App\Models\MembershipApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InterviewAssessment>
 */
class InterviewAssessmentFactory extends Factory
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
            'interviewer_id' => null,
            'rescheduled_from_id' => null,
            'scheduled_at' => fake()->dateTimeBetween('+1 day', '+1 month'),
            'venue' => fake()->city(),
            'status' => 'scheduled',
            'outcome' => 'pending',
            'assessment_notes' => null,
            'recommendation' => null,
            'completed_at' => null,
        ];
    }
}
