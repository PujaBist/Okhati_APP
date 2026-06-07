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
        // --- PASTE THE CODE HERE ---
        dd('Observer is triggered! Status changed to: ' . $request->status);
        
        if ($request->wasChanged('status') && in_array($request->status, ['approved', 'rejected'])) {
            $this->sendNotifications($request);
        }
    }

    // ... rest of the file
}