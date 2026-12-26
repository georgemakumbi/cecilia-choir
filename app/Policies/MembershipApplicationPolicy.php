<?php

namespace App\Policies;

use App\Models\MembershipApplication;
use App\Models\User;

class MembershipApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('applications.view');
    }

    public function view(User $user, MembershipApplication $membershipApplication): bool
    {
        return $user->can('applications.view');
    }

    public function review(User $user, MembershipApplication $membershipApplication): bool
    {
        return $user->can('applications.review');
    }

    public function scheduleInterview(User $user, MembershipApplication $membershipApplication): bool
    {
        return $user->can('interviews.manage');
    }

    public function decide(User $user, MembershipApplication $membershipApplication): bool
    {
        return $user->can('applications.decide');
    }
}
