<?php

namespace App\Notifications;

use App\Models\Reminder;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class MedicineReminderNotification extends Notification
{
    use Queueable;

    public function __construct(public Reminder $reminder)
    {
    }

    public function via(object $notifiable): array
    {
        // CA-11: both email + in-app (database)
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $medicine = $this->reminder->userMedicine;
        $time     = \Carbon\Carbon::parse($this->reminder->remind_at)->format('h:i A');

        // CA-12: attach photo if available
        $mail = (new MailMessage)
            ->subject("💊 Time to take {$medicine->name}")
            ->greeting("Medicine Reminder — {$time}")
            ->line("It's time to take your **{$medicine->name}**.")
            ->when($medicine->dosage, fn ($m) => $m->line("Dosage: {$medicine->dosage}"))
            ->action('Open Okhati', url('/user'))
            ->line("You can snooze this reminder for {$this->reminder->snooze_duration} minutes if needed.");

        // CA-12: attach medicine photo to email
        if ($medicine->photo) {
            $photoPath = Storage::disk('public')->path($medicine->photo);
            if (file_exists($photoPath)) {
                $mail->attach($photoPath, [
                    'as'   => 'medicine-photo.' . pathinfo($photoPath, PATHINFO_EXTENSION),
                    'mime' => 'image/jpeg',
                ]);
            }
        }

        return $mail;
    }

    public function toDatabase(object $notifiable): array
    {
        $medicine = $this->reminder->userMedicine;
        $time     = \Carbon\Carbon::parse($this->reminder->remind_at)->format('h:i A');

        return [
            // CA-11: in-app notification data
            'title'        => "Time to take {$medicine->name}",
            'body'         => "Scheduled at {$time}" . ($medicine->dosage ? " — {$medicine->dosage}" : ''),
            'reminder_id'  => $this->reminder->id,
            'medicine_id'  => $medicine->id,
            'medicine_name'=> $medicine->name,
            'dosage'       => $medicine->dosage,
            // CA-12: photo URL for display in notification bell/screen
            'photo_url'    => $medicine->photo
                ? Storage::disk('public')->url($medicine->photo)
                : null,
            'snooze_duration' => $this->reminder->snooze_duration,
        ];
    }
}