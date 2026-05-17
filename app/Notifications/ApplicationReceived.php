<?php

namespace App\Notifications;

use App\Domain\Application\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Application $application, public readonly string $audience = 'candidate') {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $jobTitle = $this->application->job?->title;

        return (new MailMessage)
            ->subject($this->audience === 'employer' ? 'New application received' : 'Application received')
            ->line($this->audience === 'employer'
                ? "A candidate applied for {$jobTitle}."
                : "Your application for {$jobTitle} was received.");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'application_id' => $this->application->id,
            'job_id' => $this->application->job_id,
            'type' => 'application_received',
            'audience' => $this->audience,
        ];
    }
}
