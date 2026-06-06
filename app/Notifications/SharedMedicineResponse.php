<?php

namespace App\Notifications;

use App\Models\SharedMedicineRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Filament\Notifications\Notification as FilamentNotification;

class SharedMedicineResponse extends Notification
{
    use Queueable;

    public function __construct(
        public SharedMedicineRequest $request
    ) {}

    public function via($notifiable): array
    {
        return ['database', 'mail']; // Database (in-app) + Email
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $patient = $this->request->user;
        $status = $this->request->status;
        $itemName = $this->request->shareable_name;
        $itemType = $this->request->shareable_type;

        $subject = $status === 'accepted' 
            ? "✅ Patient Accepted Shared {$itemType}" 
            : "❌ Patient Rejected Shared {$itemType}";

        return (new MailMessage)
            ->subject($subject)
            ->greeting($status === 'accepted' ? 'Good News!' : 'Patient Response')
            ->line("**Patient:** {$patient->name}")
            ->line("**Item:** {$itemName}")
            ->line("**Type:** " . ucfirst($itemType))
            ->line("**Status:** " . strtoupper($status))
            ->when($this->request->patient_message, function ($mail) {
                return $mail->line("**Patient Message:** {$this->request->patient_message}");
            })
            ->action('View Patient Details', url("/pharmacist/shared-medicine-requests/{$this->request->id}/edit"))
            ->line('Thank you for using our pharmacy management system!');
    }

    /**
     * Get the array representation of the notification (for database/in-app).
     */
    public function toArray($notifiable): array
    {
        $patient = $this->request->user;
        $status = $this->request->status;
        $itemName = $this->request->shareable_name;

        return [
            'type' => 'shared_medicine_response',
            'title' => $status === 'accepted' ? 'Patient Accepted!' : 'Patient Rejected',
            'body' => "{$patient->name} has {$status} the shared {$this->request->shareable_type}: {$itemName}",
            'icon' => $status === 'accepted' ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle',
            'color' => $status === 'accepted' ? 'success' : 'danger',
            'request_id' => $this->request->id,
            'patient_id' => $patient->id,
            'patient_name' => $patient->name,
            'item_name' => $itemName,
            'item_type' => $this->request->shareable_type,
            'status' => $status,
        ];
    }

    /**
     * Send Filament in-app notification (popup)
     */
    public static function sendFilamentNotification(SharedMedicineRequest $request): void
    {
        $patient = $request->user;
        $status = $request->status;
        $itemName = $request->shareable_name;

        FilamentNotification::make()
            ->title($status === 'accepted' ? '✅ Patient Accepted!' : '❌ Patient Rejected')
            ->body("{$patient->name} has **{$status}** the shared {$request->shareable_type}: **{$itemName}**")
            ->icon($status === 'accepted' ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
            ->iconColor($status === 'accepted' ? 'success' : 'danger')
            ->actions([
                \Filament\Notifications\Actions\Action::make('view')
                    ->label('View Details')
                    ->url("/pharmacist/shared-medicine-requests/{$request->id}/edit")
                    ->button(),
            ])
            ->persistent()
            ->sendToDatabase($request->sharedBy); // Send to pharmacist who shared it
    }
}
