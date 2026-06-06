<?php

namespace App\Services;

use App\Models\PatientInventory;
use App\Models\Pharmacy;
use App\Models\User;
use App\Notifications\LowStockAlertNotification;
use Illuminate\Support\Collection;

class PatientInventoryAlertService
{
    /**
     * Check and send alerts for a specific pharmacy
     */
    public function checkAlertsForPharmacy(Pharmacy $pharmacy): Collection
    {
        $alerts = collect();
        
        // Get all patient inventories for this pharmacy
        $inventories = PatientInventory::where('pharmacy_id', $pharmacy->id)
            ->with(['user', 'medicine'])
            ->get();
        
        foreach ($inventories as $inventory) {
            // Update alert status (calculates days remaining, alert level)
            $inventory->updateAlertStatus();
            
            $shouldAlert = $this->shouldSendAlert($inventory);
            
            if ($shouldAlert) {
                $this->sendAlert($inventory, $pharmacy);
                $alerts->push($inventory);
            }
        }
        
        return $alerts;
    }

    /**
     * Check if we should send an alert
     */
    protected function shouldSendAlert(PatientInventory $inventory): bool
    {
        // Don't alert if stock is normal
        if ($inventory->alert_status === 'normal') {
            return false;
        }
        
        // Don't spam - only alert once per day
        if ($inventory->last_alert_sent && $inventory->last_alert_sent->isToday()) {
            return false;
        }
        
        // Alert if critical or low and not acknowledged
        return in_array($inventory->alert_status, ['critical', 'low']);
    }

    /**
     * Send alert to pharmacy
     */
    protected function sendAlert(PatientInventory $inventory, Pharmacy $pharmacy): void
    {
        // Get pharmacy owner/staff
        $pharmacyUser = $pharmacy->user;
        
        if (!$pharmacyUser) {
            return;
        }
        
        // Send database + email notification
        $pharmacyUser->notify(new LowStockAlertNotification(
            $inventory,
            $inventory->alert_status
        ));
        
        // Send in-app Filament notification
        LowStockAlertNotification::sendFilamentNotification(
            $inventory,
            $inventory->alert_status
        );
        
        // Update last alert sent timestamp
        $inventory->update([
            'last_alert_sent' => now(),
        ]);
    }

    /**
     * Check all pharmacies (for scheduled job)
     */
    public function checkAllPharmacies(): Collection
    {
        $allAlerts = collect();
        
        $pharmacies = Pharmacy::where('is_approved', true)->get();
        
        foreach ($pharmacies as $pharmacy) {
            $alerts = $this->checkAlertsForPharmacy($pharmacy);
            $allAlerts = $allAlerts->merge($alerts);
        }
        
        return $allAlerts;
    }

    /**
     * Check after inventory update (when stock changes)
     */
    public function checkAfterUpdate(PatientInventory $inventory): void
    {
        $inventory->updateAlertStatus();
        
        if ($this->shouldSendAlert($inventory)) {
            $this->sendAlert($inventory, $inventory->pharmacy);
        }
    }
}
