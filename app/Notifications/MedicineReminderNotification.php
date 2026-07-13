<?php

namespace App\Notifications;

use App\Models\Reminder;
use Filament\Notifications\Notification as FilamentNotification;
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
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $medicine = $this->reminder->userMedicine;
        $time = \Carbon\Carbon::parse($this->reminder->remind_at)->format('h:i A');

        $mail = (new MailMessage)
            ->subject("💊 Time to take {$medicine->name}")
            ->greeting("Medicine Reminder — {$time}")
            ->line("It's time to take your **{$medicine->name}**.")
            ->when($medicine->dosage, fn($m) => $m->line("Dosage: {$medicine->dosage}"))
            ->action('Open Okhati', url('/user'))
            ->line("You can snooze this reminder for {$this->reminder->snooze_duration} minutes if needed.");

        if ($medicine->photo) {
            $photoPath = Storage::disk('public')->path($medicine->photo);
            if (file_exists($photoPath)) {
                $mail->attach($photoPath, [
                    'as' => 'medicine-photo.' . pathinfo($photoPath, PATHINFO_EXTENSION),
                    'mime' => 'image/jpeg',
                ]);
            }
        }

        return $mail;
    }

    public function toDatabase(object $notifiable): array
    {
        $medicine = $this->reminder->userMedicine;
        $time = \Carbon\Carbon::parse($this->reminder->remind_at)->format('h:i A');

        return [
            'title' => "Time to take {$medicine->name}",
            'body' => "Scheduled at {$time}" . ($medicine->dosage ? " — {$medicine->dosage}" : ''),
            'reminder_id' => $this->reminder->id,
            'medicine_id' => $medicine->id,
            'medicine_name' => $medicine->name,
            'dosage' => $medicine->dosage,
            'photo_url' => $medicine->photo
                ? Storage::disk('public')->url($medicine->photo)
                : null,
            'snooze_duration' => $this->reminder->snooze_duration,
        ];
    }

    /**
     * Also send via Filament's notification bell (CA-11: in-app).
     */
    public static function sendFilamentNotification(Reminder $reminder): void
    {
        $medicine = $reminder->userMedicine;
        $time = \Carbon\Carbon::parse($reminder->remind_at)->format('h:i A');

        FilamentNotification::make()
            ->title("Time to take {$medicine->name}")
            ->body("Scheduled at {$time}" . ($medicine->dosage ? " — {$medicine->dosage}" : ''))
            ->icon('heroicon-o-bell')
            ->iconColor('warning')
            ->sendToDatabase($reminder->user);
    }
}