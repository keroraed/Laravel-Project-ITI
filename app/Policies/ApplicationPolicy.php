<?php

namespace App\Policies;

use App\Domain\Application\Enums\ApplicationStatus;
use App\Domain\Application\Models\Application;
use App\Domain\Job\Enums\JobStatus;
use App\Domain\Job\Models\Job;
use App\Domain\User\Models\User;

class ApplicationPolicy
{
    public function apply(User $user, Job $job): bool
    {
        return $user->role === 'candidate' && $job->status === JobStatus::Approved;
    }

    public function withdraw(User $user, Application $application): bool
    {
        return $application->candidate_id === $user->id && $application->status !== ApplicationStatus::Withdrawn;
    }

    public function updateStatus(User $user, Application $application): bool
    {
        return $application->job?->employer_id === $user->id;
    }

    public function pay(User $user, Application $application): bool
    {
        return $application->job?->employer_id === $user->id && $application->status === ApplicationStatus::Accepted;
    }
}
