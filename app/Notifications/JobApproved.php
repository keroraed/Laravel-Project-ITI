<?php

namespace App\Notifications;

use App\Domain\Job\Models\Job;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JobApproved extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Job $job) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Job moderation update')
            ->line("Your job '{$this->job->title}' is now {$this->job->status->value}.");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'job_id' => $this->job->id,
            'status' => $this->job->status->value,
            'type' => 'job_moderation_update',
        ];
    }
}
