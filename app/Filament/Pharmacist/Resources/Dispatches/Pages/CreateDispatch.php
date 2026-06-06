<?php

namespace App\Filament\Pharmacist\Resources\Dispatches\Pages;

use App\Filament\Pharmacist\Resources\Dispatches\DispatchResource;
use App\Models\Dispatch;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateDispatch extends CreateRecord
{
    protected static string $resource = DispatchResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set default values
        $data['dispatched_by'] = auth()->id();
        $data['pharmacy_id'] = auth()->user()->pharmacy_id;
        $data['status'] = 'pending';
        
        return $data;
    }

    
    protected function afterCreate(): void
    {
        $dispatch = $this->record;
        
        // Verify OTP
        $enteredOtp = $this->form->getState()['otp'] ?? null;
        
        if ($enteredOtp) {
            // Get the user's OTP (assuming user has generated OTP beforehand)
            $user = $dispatch->user;
            
            if ($user->otp === $enteredOtp && $user->otp_expires_at && now()->lessThan($user->otp_expires_at)) {
                // OTP is valid
                $dispatch->update([
                    'otp' => $enteredOtp,
                    'otp_verified_at' => now(),
                    'status' => 'verified',
                ]);
                
                // Log the action
                $dispatch->logs()->create([
                    'performed_by' => auth()->id(),
                    'action' => 'created',
                    'description' => 'Dispatch created and OTP verified',
                    'metadata' => [
                        'user_id' => $dispatch->user_id,
                        'dose_id' => $dispatch->dose_id,
                        'quantity' => $dispatch->quantity,
                        'ip_address' => request()->ip(),
                    ],
                ]);
                
                // Clear user's OTP
                $user->update([
                    'otp' => null,
                    'otp_expires_at' => null,
                ]);
                
                Notification::make()
                    ->success()
                    ->title('Dispatch Created Successfully')
                    ->body('OTP verified and dispatch has been created.')
                    ->send();
            } else {
                // OTP is invalid
                $dispatch->logs()->create([
                    'performed_by' => auth()->id(),
                    'action' => 'otp_failed',
                    'description' => 'Invalid or expired OTP',
                    'metadata' => [
                        'attempted_otp' => $enteredOtp,
                        'ip_address' => request()->ip(),
                    ],
                ]);
                
                // Delete the dispatch if OTP is invalid
                $dispatch->delete();
                
                Notification::make()
                    ->danger()
                    ->title('Invalid OTP')
                    ->body('The OTP is invalid or expired. Dispatch was not created.')
                    ->send();
                
                $this->halt();
            }
        } else {
            // Log creation without OTP
            $dispatch->logs()->create([
                'performed_by' => auth()->id(),
                'action' => 'created',
                'description' => 'Dispatch created without OTP verification',
                'metadata' => [
                    'ip_address' => request()->ip(),
                ],
            ]);
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}