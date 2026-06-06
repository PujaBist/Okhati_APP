<?php

namespace App\Notifications;

use App\Models\RestockRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Filament\Notifications\Notification as FilamentNotification;

class RestockRequestStatusChanged extends Notification
{
    use Queueable;

    public function __construct(
        public RestockRequest $request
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
        $pharmacy = $this->request->pharmacy;

        $subject = $status === 'approved' 
            ? "✅ Patient Approved Restock Request" 
            : "❌ Patient Rejected Restock Request";

        $greeting = $status === 'approved' ? 'Good News!' : 'Patient Response';

        $mail = (new MailMessage)
            ->subject($subject)
            ->greeting($greeting)
            ->line("**Patient:** {$patient->name}")
            ->line("**Patient Phone:** {$patient->phone}")
            ->line("**Status:** Patient has " . strtoupper($status) . " the restock request")
            ->line("**Requested Date:** {$this->request->created_at->format('M d, Y h:i A')}");

        if ($this->request->review_notes) {
            $mail->line("**Patient Message:** {$this->request->review_notes}");
        }

        if ($status === 'approved') {
            $mail->line('✅ Patient confirmed they need the medicines. You can now plan the delivery.')
                 ->action('View Restock Request', url("/pharmacist/restock-requests/{$this->request->id}/edit"));
        } else {
            $mail->line('❌ Patient declined the restock. No delivery needed.')
                 ->action('View Details', url("/pharmacist/restock-requests/{$this->request->id}/edit"));
        }

        // Show medicines snapshot if available
        if ($this->request->medicines_snapshot && count($this->request->medicines_snapshot) > 0) {
            $mail->line('**Requested Medicines:**');
            foreach ($this->request->medicines_snapshot as $medicine) {
                $medicineName = $medicine['medicine'] ?? 'Unknown';
                $stock = $medicine['stock'] ?? 0;
                $needed = $medicine['needed'] ?? 0;
                $mail->line("- {$medicineName}: Current stock {$stock}, Needed {$needed}");
            }
        }

        return $mail->line('Thank you for using our pharmacy management system!');
    }

    /**
     * Get the array representation of the notification (for database/in-app).
     */
    public function toArray($notifiable): array
    {
        $patient = $this->request->user;
        $status = $this->request->status;

        return [
            'type' => 'restock_request_status_changed',
            'title' => $status === 'approved' ? 'Patient Approved Restock' : 'Patient Rejected Restock',
            'body' => "{$patient->name} has {$status} the restock request",
            'icon' => $status === 'approved' ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle',
            'color' => $status === 'approved' ? 'success' : 'danger',
            'request_id' => $this->request->id,
            'patient_id' => $patient->id,
            'patient_name' => $patient->name,
            'patient_phone' => $patient->phone,
            'status' => $status,
            'patient_message' => $this->request->review_notes,
            'medicines' => $this->request->medicines_snapshot,
        ];
    }

    /**
     * Send Filament in-app notification (popup)
     */
    public static function sendFilamentNotification(RestockRequest $request): void
    {
        $patient = $request->user;
        $status = $request->status;
        $pharmacy = $request->pharmacy;

        $title = $status === 'approved' 
            ? '✅ Patient Approved Restock' 
            : '❌ Patient Rejected Restock';

        $body = $status === 'approved'
            ? "**{$patient->name}** confirmed they need the medicines. You can now plan delivery."
            : "**{$patient->name}** declined the restock. No delivery needed.";

        if ($request->review_notes) {
            $body .= "\n\n**Patient Message:** {$request->review_notes}";
        }

        // Get all users from the pharmacy to notify
        $pharmacyUsers = \App\Models\User::whereHas('roles', function ($query) {
            $query->where('name', 'pharmacist');
        })->where('pharmacy_id', $request->pharmacy_id)->get();

        foreach ($pharmacyUsers as $user) {
            FilamentNotification::make()
                ->title($title)
                ->body($body)
                ->icon($status === 'approved' ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                ->iconColor($status === 'approved' ? 'success' : 'danger')
                ->actions([
                    \Filament\Notifications\Actions\Action::make('view')
                        ->label('View Details')
                        ->url("/pharmacist/restock-requests/{$request->id}/edit")
                        ->button(),
                ])
                ->persistent()
                ->sendToDatabase($user);
        }
    }
}
