<?php

namespace App\Policies;

use App\Domain\Job\Models\Job;
use App\Domain\User\Models\User;

class JobPolicy
{
    public function view(User $user, Job $job): bool
    {
        return $user->isAdmin() || $job->employer_id === $user->id;
    }

    public function update(User $user, Job $job): bool
    {
        return $job->employer_id === $user->id;
    }

    public function delete(User $user, Job $job): bool
    {
        return $user->isAdmin() || $job->employer_id === $user->id;
    }

    public function viewApplications(User $user, Job $job): bool
    {
        return $job->employer_id === $user->id;
    }
}
