<?php

namespace App\Console\Commands;

use App\Services\PatientInventoryAlertService;
use Illuminate\Console\Command;

class CheckPatientInventoryAlertsCommand extends Command
{
    protected $signature = 'alerts:check-patient-inventory';

    protected $description = 'Check all patient inventories for low stock and send alerts to pharmacies';

    public function handle(PatientInventoryAlertService $service): int
    {
        $this->info('Checking all patient inventories for low stock...');
        
        $alerts = $service->checkAllPharmacies();
        
        $this->info("Sent {$alerts->count()} low stock alerts.");
        
        // Group by pharmacy
        $byPharmacy = $alerts->groupBy('pharmacy_id');
        
        foreach ($byPharmacy as $pharmacyId => $pharmacyAlerts) {
            $pharmacy = $pharmacyAlerts->first()->pharmacy;
            $critical = $pharmacyAlerts->where('alert_status', 'critical')->count();
            $low = $pharmacyAlerts->where('alert_status', 'low')->count();
            
            $this->line("  {$pharmacy->pharmacy_name}: {$critical} critical, {$low} low");
        }
        
        return Command::SUCCESS;
    }
}
