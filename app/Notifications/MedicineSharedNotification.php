<?php

namespace App\Notifications;

use App\Models\SharedMedicineRequest;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MedicineSharedNotification extends Notification
{
    use Queueable;

    public function __construct(public SharedMedicineRequest $request)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $name     = $this->request->shareable_name;
        $pharmacy = $this->request->pharmacy?->name ?? 'Your pharmacy';
        $type     = $this->request->shareable_type === 'group' ? 'prescription' : 'medicine';

        return (new MailMessage)
            ->subject("💊 {$pharmacy} shared a {$type} with you")
            ->greeting("New {$type} shared")
            ->line("{$pharmacy} has shared **{$name}** with you.")
            ->line('Please log in to your Okhati dashboard to review and accept or reject it.')
            ->action('Review Now', url('/user/shared-requests'))
            ->line('This request will expire if not responded to.');
    }

    public function toDatabase(object $notifiable): array
    {
        $name     = $this->request->shareable_name;
        $pharmacy = $this->request->pharmacy?->name ?? 'Your pharmacy';
        $type     = $this->request->shareable_type === 'group' ? 'prescription' : 'medicine';

        return [
            'title'      => "{$pharmacy} shared a {$type} with you",
            'body'       => "Review \"{$name}\" and accept or reject it.",
            'request_id' => $this->request->id,
            'type'       => $type,
        ];
    }

    /**
     * CA-29: also send Filament bell notification.
     */
    public static function sendFilamentNotification(SharedMedicineRequest $request): void
    {
        $name     = $request->shareable_name;
        $pharmacy = $request->pharmacy?->name ?? 'Your pharmacy';
        $type     = $request->shareable_type === 'group' ? 'prescription' : 'medicine';

        FilamentNotification::make()
            ->title("{$pharmacy} shared a {$type}")
            ->body("Review \"{$name}\" — accept or reject.")
            ->icon('heroicon-o-inbox-arrow-down')
            ->iconColor('info')
            ->actions([
                Action::make('review')
                    ->label('Review')
                    ->url('/user/shared-requests'),
            ])
            ->sendToDatabase($request->user);
    }
}