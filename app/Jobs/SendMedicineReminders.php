<?php

namespace App\Jobs;

use App\Models\Reminder;
use App\Notifications\MedicineReminderNotification;
use Filament\Notifications\Notification as FilamentNotification;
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
        $hour   = now()->format('H');
        $minute = now()->format('i');

        Log::info("SendMedicineReminders running at {$hour}:{$minute}");

        Reminder::query()
            ->where('is_active', true)
            ->whereRaw('HOUR(remind_at) = ?', [$hour])
            ->whereRaw('MINUTE(remind_at) = ?', [$minute])
            ->whereHas('userMedicine', fn ($q) => $q->where('status', 'active'))
            ->with(['user', 'userMedicine'])
            ->each(function (Reminder $reminder) {
                if ($reminder->isSnoozed()) {
                    Log::info("Reminder {$reminder->id} is snoozed, skipping.");
                    return;
                }

                try {
                    // Send to the patient themselves
                    $reminder->user?->notify(new MedicineReminderNotification($reminder));
                    MedicineReminderNotification::sendFilamentNotification($reminder);

                    // CA-25: also notify guardians with a "dependent" label
                    $this->notifyGuardians($reminder);

                    $reminder->updateQuietly(['last_notified_at' => now()]);
                    Log::info("Notification sent for reminder ID: {$reminder->id}");
                } catch (\Exception $e) {
                    Log::error("Failed to send notification for reminder {$reminder->id}: " . $e->getMessage());
                }
            });

        Log::info("SendMedicineReminders completed.");
    }

    /**
     * CA-25: Send reminder notifications to all guardians of the patient,
     * with a "dependent" label so guardians know which patient it's for.
     */
    private function notifyGuardians(Reminder $reminder): void
    {
        $patient  = $reminder->user;
        $medicine = $reminder->userMedicine;
        $time     = \Carbon\Carbon::parse($reminder->remind_at)->format('h:i A');

        if (! $patient) return;

        $patient->guardians()->each(function ($guardian) use ($patient, $medicine, $time) {
            // CA-25: unified notification feed with dependent label
            FilamentNotification::make()
                ->title("💊 {$patient->name}: Time to take {$medicine->name}")
                ->body("Dependent reminder — Scheduled at {$time}" . ($medicine->dosage ? " — {$medicine->dosage}" : ''))
                ->icon('heroicon-o-bell')
                ->iconColor('warning')
                ->sendToDatabase($guardian);
        });
    }
}