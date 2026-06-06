<?php

namespace App\Observers;

use App\Models\SharedMedicineRequest;
use App\Notifications\SharedMedicineResponse;

class SharedMedicineRequestObserver
{
    /**
     * Handle the SharedMedicineRequest "updated" event.
     */
    public function updated(SharedMedicineRequest $request): void
    {
        // Only notify if status changed from pending to accepted/rejected
        if ($request->wasChanged('status') && in_array($request->status, ['accepted', 'rejected'])) {
            $this->sendNotifications($request);
        }
    }

    /**
     * Send notifications to pharmacy
     */
    protected function sendNotifications(SharedMedicineRequest $request): void
    {
        // Get the pharmacist who shared the medicine
        $pharmacist = $request->sharedBy;
        
        if (!$pharmacist) {
            return;
        }
        
        // Send database + email notification
        $pharmacist->notify(new SharedMedicineResponse($request));
        
        // Send Filament in-app popup notification
        SharedMedicineResponse::sendFilamentNotification($request);
        
        // Mark as notified
        $request->update([
            'pharmacy_notified' => true,
            'pharmacy_notified_at' => now(),
        ]);
    }
}
