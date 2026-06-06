<?php

namespace App\Observers;

use App\Models\RestockRequest;
use App\Notifications\RestockRequestStatusChanged;

class RestockRequestObserver
{
    /**
     * Handle the RestockRequest "updated" event.
     */
    public function updated(RestockRequest $request): void
    {
        // Only notify if status changed to approved or rejected
        if ($request->wasChanged('status') && in_array($request->status, ['approved', 'rejected'])) {
            $this->sendNotifications($request);
        }
    }

    /**
     * Send notifications to pharmacy
     */
    protected function sendNotifications(RestockRequest $request): void
    {
        // Get the pharmacy
        $pharmacy = $request->pharmacy;
        
        if (!$pharmacy) {
            return;
        }
        
        // Get all pharmacist users from this pharmacy
        $pharmacistUsers = \App\Models\User::whereHas('roles', function ($query) {
            $query->where('name', 'pharmacist');
        })->where('pharmacy_id', $request->pharmacy_id)->get();
        
        // Send database + email notification to all pharmacists
        foreach ($pharmacistUsers as $user) {
            $user->notify(new RestockRequestStatusChanged($request));
        }
        
        // Send Filament in-app popup notification
        RestockRequestStatusChanged::sendFilamentNotification($request);
        
        // Mark as notified
        $request->update([
            'pharmacy_notified' => true,
            'pharmacy_notified_at' => now(),
        ]);
    }
}
