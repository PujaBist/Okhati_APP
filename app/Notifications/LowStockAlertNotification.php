<?php

namespace App\Notifications;

use App\Models\PatientInventory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Filament\Notifications\Notification as FilamentNotification;

class LowStockAlertNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public PatientInventory $inventory,
        public string $alertType // 'critical' or 'low'
    ) {}

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail']; // Can add 'mail' if email configured
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $patientName = $this->inventory->user->name;
        $medicineName = $this->inventory->medicine->name;
        $stock = $this->inventory->current_stock;
        $daysLeft = $this->inventory->days_remaining;

        return (new MailMessage)
            ->subject("🔔 {$this->alertType} Stock Alert - {$patientName}")
            ->greeting("Low Stock Alert!")
            ->line("**Patient:** {$patientName}")
            ->line("**Medicine:** {$medicineName}")
            ->line("**Current Stock:** {$stock} units")
            ->line("**Days Remaining:** ~{$daysLeft} days")
            ->line("**Priority:** " . strtoupper($this->alertType))
            ->action('View Patient Inventory', url('/pharmacist/patient-inventories'))
            ->line('Please contact the patient to arrange a refill.');
    }

    /**
     * Get the array representation of the notification (for database).
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'low_stock_alert',
            'alert_type' => $this->alertType,
            'patient_id' => $this->inventory->user_id,
            'patient_name' => $this->inventory->user->name,
            'medicine_id' => $this->inventory->medicine_id,
            'medicine_name' => $this->inventory->medicine->name,
            'current_stock' => $this->inventory->current_stock,
            'days_remaining' => $this->inventory->days_remaining,
            'threshold' => $this->inventory->low_stock_threshold,
            'inventory_id' => $this->inventory->id,
        ];
    }

    /**
     * Send Filament notification (in-app popup)
     */
    public static function sendFilamentNotification(PatientInventory $inventory, string $alertType): void
    {
        $patientName = $inventory->user->name;
        $medicineName = $inventory->medicine->name;
        $stock = $inventory->current_stock;
        $daysLeft = $inventory->days_remaining ?? 0;

        FilamentNotification::make()
            ->title($alertType === 'critical' ? '🔴 Critical Stock Alert!' : '🟡 Low Stock Alert')
            ->body("{$patientName} has only **{$stock} units** of {$medicineName} left (~{$daysLeft} days)")
            ->icon($alertType === 'critical' ? 'heroicon-o-exclamation-triangle' : 'heroicon-o-bell')
            ->iconColor($alertType === 'critical' ? 'danger' : 'warning')
            ->actions([
                \Filament\Notifications\Actions\Action::make('view')
                    ->label('View Inventory')
                    ->url("/pharmacist/patient-inventories/{$inventory->id}/edit")
                    ->button(),
                \Filament\Notifications\Actions\Action::make('acknowledge')
                    ->label('Acknowledge')
                    ->color('success')
                    ->action(function () use ($inventory) {
                        $inventory->acknowledge();
                    }),
            ])
            ->persistent() // Stays until dismissed
            ->send();
    }
}
