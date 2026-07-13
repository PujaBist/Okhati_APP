<?php

namespace App\Jobs;

use App\Models\Reminder;
use App\Notifications\MedicineReminderNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendMedicineReminders implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $hour = now()->format('H');
        $minute = now()->format('i');

        Log::info("SendMedicineReminders running at {$hour}:{$minute}");

        Reminder::query()
            ->where('is_active', true)
            ->whereRaw('HOUR(remind_at) = ?', [$hour])
            ->whereRaw('MINUTE(remind_at) = ?', [$minute])
            ->whereHas('userMedicine', fn($q) => $q->where('status', 'active'))
            ->with(['user', 'userMedicine'])
            ->each(function (Reminder $reminder) {
                if ($reminder->isSnoozed()) {
                    Log::info("Reminder {$reminder->id} is snoozed, skipping.");
                    return;
                }

                try {
                    // CA-11: send email + Laravel database notification
                    $reminder->user?->notify(new MedicineReminderNotification($reminder));

                    // CA-11: send Filament bell notification
                    MedicineReminderNotification::sendFilamentNotification($reminder);

                    $reminder->updateQuietly(['last_notified_at' => now()]);
                    Log::info("Notification sent for reminder ID: {$reminder->id}");
                } catch (\Exception $e) {
                    Log::error("Failed to send notification for reminder {$reminder->id}: " . $e->getMessage());
                }
            });

        Log::info("SendMedicineReminders completed.");
    }
}