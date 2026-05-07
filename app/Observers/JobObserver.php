<?php

namespace App\Observers;

use App\Domain\Job\Enums\JobStatus;
use App\Domain\Job\Models\Job;
use App\Notifications\JobApproved;

class JobObserver
{
    public function created(Job $job): void
    {
        $job->searchable();
    }

    public function updated(Job $job): void
    {
        if ($job->wasChanged('status') && in_array($job->status, [JobStatus::Approved, JobStatus::Rejected], true)) {
            $job->employer?->notify(new JobApproved($job));
        }
    }
}
