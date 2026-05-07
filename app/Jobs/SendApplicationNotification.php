<?php

namespace App\Jobs;

use App\Domain\Application\Models\Application;
use App\Notifications\ApplicationReceived;
use App\Notifications\ApplicationStatusChanged;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendApplicationNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly int $applicationId, public readonly string $event) {}

    public function handle(): void
    {
        $application = Application::query()->with(['candidate', 'job.employer'])->findOrFail($this->applicationId);

        if ($this->event === 'received') {
            $application->candidate?->notify(new ApplicationReceived($application, 'candidate'));
            $application->job?->employer?->notify(new ApplicationReceived($application, 'employer'));

            return;
        }

        $application->candidate?->notify(new ApplicationStatusChanged($application));
    }
}
