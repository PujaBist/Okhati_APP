<?php

namespace App\Notifications;

use App\Models\Pharmacy;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ProviderSuspended extends Notification
{
    use Queueable;

    public function __construct(
        public Pharmacy $pharmacy,
        public bool $revoked = false,   // false = suspended, true = revoked
        public bool $isOwner = false,   // tailor wording for the owner vs customers
        public ?string $reason = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $name = $this->pharmacy->pharmacy_name;

        // Permanent removal (revoke)
        if ($this->revoked) {
            return (new MailMessage)
                ->subject("{$name} has been removed from Okhati")
                ->line($this->isOwner
                    ? "Your pharmacy \"{$name}\" has been removed from the platform and can no longer operate."
                    : "{$name} has been removed from the platform. Please choose another service provider.")
                ->when($this->isOwner && $this->reason, fn ($m) => $m->line('Reason: ' . $this->reason));
        }

        // Temporary block (suspend)
        return (new MailMessage)
            ->subject("{$name} has been suspended")
            ->line($this->isOwner
                ? "Your pharmacy \"{$name}\" has been temporarily suspended. You cannot operate until it is reactivated."
                : "{$name} has been suspended by the administrator. Services from this provider are temporarily unavailable.")
            ->when($this->isOwner && $this->reason, fn ($m) => $m->line('Reason: ' . $this->reason));
    }
}