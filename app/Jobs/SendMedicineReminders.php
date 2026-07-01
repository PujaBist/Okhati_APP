<?php

namespace App\Jobs;

use App\Models\Reminder;
use App\Notifications\MedicineReminderNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendMedicineReminders implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $now = now()->format('H:i');

        // CA-11: find all active reminders scheduled for this exact minute
        Reminder::query()
            ->where('is_active', true)
            ->whereTime('remind_at', $now)
            ->whereHas('userMedicine', fn ($q) => $q->where('status', 'active'))
            ->with(['user', 'userMedicine'])
            ->each(function (Reminder $reminder) {
                // CA-14: skip if currently snoozed
                if ($reminder->isSnoozed()) {
                    return;
                }

                // Fire the notification
                $reminder->user?->notify(
                    new MedicineReminderNotification($reminder)
                );

                // Update last notified timestamp
                $reminder->updateQuietly(['last_notified_at' => now()]);
            });
    }
}