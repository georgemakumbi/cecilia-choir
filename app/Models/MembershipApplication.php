<?php

namespace App\Models;

use Database\Factories\MembershipApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'application_number', 'full_name', 'email', 'phone', 'gender', 'date_of_birth',
    'residential_address', 'voice_section', 'previous_choir_experience', 'musical_skills',
    'reason_for_joining', 'privacy_consented_at', 'status',
])]
class MembershipApplication extends Model
{
    /** @use HasFactory<MembershipApplicationFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'privacy_consented_at' => 'datetime',
        ];
    }

    public function interviewAssessments(): HasMany
    {
        return $this->hasMany(InterviewAssessment::class);
    }

    public function latestInterviewAssessment(): HasOne
    {
        return $this->hasOne(InterviewAssessment::class)->latestOfMany();
    }

    public function decisions(): HasMany
    {
        return $this->hasMany(MembershipApplicationDecision::class);
    }

    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }
}
