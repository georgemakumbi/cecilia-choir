<?php

namespace App\Policies;

use App\Models\InterviewAssessment;
use App\Models\User;

class InterviewAssessmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('interviews.manage');
    }

    public function view(User $user, InterviewAssessment $interviewAssessment): bool
    {
        return $user->can('interviews.manage');
    }

    public function assess(User $user, InterviewAssessment $interviewAssessment): bool
    {
        return $user->can('interviews.manage');
    }

    public function cancel(User $user, InterviewAssessment $interviewAssessment): bool
    {
        return $user->can('interviews.manage');
    }
}
