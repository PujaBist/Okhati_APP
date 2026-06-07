<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientInventory extends Model
{
    protected $table = 'patient_inventories';

    protected $fillable = [
        'pharmacy_id', 'user_id', 'medicine_id', 'frequency', 'current_stock',
        'low_stock_threshold', 'daily_consumption_rate', 'days_remaining',
        'alert_status', 'last_alert_sent', 'alert_acknowledged_at', 'acknowledged_by',
        'approved_by_id',
    ];

    protected $casts = [
        'last_alert_sent' => 'datetime',
        'alert_acknowledged_at' => 'datetime',
        'daily_consumption_rate' => 'decimal:2',
    ];

    // --- Data Synchronization Logic ---

    public static function syncFromDoses($userId, $pharmacyId)
    {
        $user = \App\Models\User::with('doses.medicine')->find($userId);
        
        if (!$user) return;

        foreach ($user->doses as $dose) {
            $inventory = self::updateOrCreate(
                ['user_id' => $userId, 'medicine_id' => $dose->medicine_id],
                [
                    'pharmacy_id' => $pharmacyId,
                    'current_stock' => $dose->stock,
                    'frequency' => $dose->frequency ?? 'daily',
                ]
            );
            
            // This ensures every synced item gets the alert status calculated immediately
            $inventory->updateAlertStatus();
        }
    }

    // --- Relationships ---
// In App\Models\PatientInventory.php

public function getIsLowStockAttribute(): bool
{
    // If the patient consumes, for example, 3 per day
    // and we want to restock when there are 2 days remaining (3 * 2 = 6)
    $threshold = $this->calculateDailyConsumption() * 2; 
    
    return $this->current_stock <= $threshold;
}
    public function pharmacy(): BelongsTo { return $this->belongsTo(Pharmacy::class); }
    public function medicine(): BelongsTo { return $this->belongsTo(Medicine::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function approver(): BelongsTo { return $this->belongsTo(User::class, 'approved_by_id'); }
    public function acknowledgedBy(): BelongsTo { return $this->belongsTo(User::class, 'acknowledged_by'); }

    // --- Inventory Logic ---
    
    public function isLowStock(): bool { return $this->current_stock <= $this->low_stock_threshold; }

    public function isCritical(): bool { return $this->current_stock <= ($this->low_stock_threshold / 2); }

    public function calculateDailyConsumption(): float
    {
        return match ($this->frequency) {
            'hourly' => 24.0,
            'daily' => 1.0,
            'weekly' => 1.0 / 7.0,
            '15_days' => 1.0 / 15.0,
            'monthly' => 1.0 / 30.0,
            default => 1.0,
        };
    }

    public function calculateDaysRemaining(): int
    {
        if ($this->daily_consumption_rate <= 0) return 0;
        return (int) ceil($this->current_stock / $this->daily_consumption_rate);
    }

    public function updateAlertStatus(): void
    {
        $this->daily_consumption_rate = $this->calculateDailyConsumption();
        $this->days_remaining = $this->calculateDaysRemaining();
        
        if ($this->isCritical()) {
            $this->alert_status = 'critical';
        } elseif ($this->isLowStock()) {
            $this->alert_status = 'low';
        } else {
            $this->alert_status = 'normal';
            $this->alert_acknowledged_at = null;
            $this->acknowledged_by = null;
        }
        $this->save();
    }

    public function acknowledge(?int $acknowledgedBy = null): void
    {
        $this->update([
            'alert_acknowledged_at' => now(),
            'acknowledged_by' => $acknowledgedBy ?? auth()->id(),
        ]);
    }
}