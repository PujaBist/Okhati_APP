<?php

namespace App\Notifications;

use App\Models\PatientInventory;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LowStockAlert extends Notification
{
    use Queueable;

    public function __construct(public PatientInventory $inventory)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $medicineName = $this->inventory->userMedicine?->name ?? 'Your medicine';
        $level = $this->inventory->alert_status === 'critical' ? 'critically low' : 'running low';

        return (new MailMessage)
            ->subject("⚠️ {$medicineName} is {$level}")
            ->greeting('Stock Alert')
            ->line("Your medicine \"{$medicineName}\" is {$level}.")
            ->line("Current stock: {$this->inventory->current_stock} units")
            ->line("Alert threshold: {$this->inventory->low_stock_threshold} units")
            ->action('View Inventory', url('/user/patient-inventories'))
            ->line('Please refill soon to avoid missing doses.');
    }

    public function toDatabase(object $notifiable): array
    {
        $medicineName = $this->inventory->userMedicine?->name ?? 'Your medicine';

        return [
            'title' => "Low stock: {$medicineName}",
            'body'  => "Only {$this->inventory->current_stock} units left (threshold: {$this->inventory->low_stock_threshold}).",
            'inventory_id' => $this->inventory->id,
            'status' => $this->inventory->alert_status,
        ];
    }
}