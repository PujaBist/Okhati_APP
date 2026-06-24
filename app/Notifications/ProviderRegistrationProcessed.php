<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ProviderRegistrationProcessed extends Notification
{
    use Queueable;

    public function __construct(public bool $approved, public ?string $reason = null) {}

    // Which channels to send on. 'mail' is built in.
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        if ($this->approved) {
            return (new MailMessage)
                ->subject('Your Okhati provider registration is approved')
                ->greeting('Welcome to Okhati')
                ->line('Your provider registration has been approved. You can now log in and start using your account.')
                ->action('Log in', url('/admin'));
        }

        return (new MailMessage)
            ->subject('Update on your Okhati provider registration')
            ->greeting('Hello')
            ->line('After review, your provider registration could not be approved at this time.')
            ->when($this->reason, fn ($mail) => $mail->line('Reason: ' . $this->reason))
            ->line('You may reach out to support if you believe this was a mistake.');
    }
}