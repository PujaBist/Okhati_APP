<?php

namespace App\Filament\Pharmacist\Resources\Dispatches\Pages;

use App\Filament\Pharmacist\Resources\Dispatches\DispatchResource;
use App\Models\Dispatch;
use App\Models\PharmacyOtp; // 🚀 Import your dynamic OTP tracking model
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Carbon\Carbon;

class CreateDispatch extends CreateRecord
{
    protected static string $resource = DispatchResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set default system properties
        $data['dispatched_by'] = auth()->id();
        $data['pharmacy_id']   = auth()->user()->pharmacy_id;
        $data['status']        = 'pending';
        
        return $data;
    }

    protected function afterCreate(): void
    {
        $dispatch   = $this->record;
        $enteredOtp = $this->form->getState()['otp'] ?? null;
        
        if ($enteredOtp) {
            $patientId = $dispatch->user_id;
            
            // 🔍 Query the matching active record cleanly without comparing times directly in raw SQL syntax
            $validOtpRecord = PharmacyOtp::where('user_id', $patientId)
                ->where('otp', $enteredOtp)
                ->where('used', false)
                ->first();
            
            // If a record exists, check its expiration safety threshold inside PHP using Carbon
            if ($validOtpRecord) {
                
                $isExpired = Carbon::parse($validOtpRecord->expires_at)->isPast();

                if (! $isExpired) {
                    // ✅ OTP IS VALID! Burn the security token instantly
                    $validOtpRecord->update([
                        'used'        => true,
                        'pharmacy_id' => auth()->user()->pharmacy_id,
                    ]);

                    // Mark this dispatch record officially completed/verified
                    $dispatch->update([
                        'otp'             => $enteredOtp,
                        'otp_verified_at' => now(),
                        'status'          => 'completed', 
                    ]);
                    
                    // 📝 Create audit trail records
                    $dispatch->logs()->create([
                        'performed_by' => auth()->id(),
                        'action'       => 'otp_verified_success',
                        'description'  => 'Dispatch created and user portal token verified successfully.',
                        'metadata'     => [
                            'user_id'    => $dispatch->user_id,
                            'dose_id'    => $dispatch->dose_id,
                            'quantity'   => $dispatch->quantity,
                            'ip_address' => request()->ip(),
                        ],
                    ]);
                    
                    Notification::make()
                        ->success()
                        ->title('Dispatch Created Successfully')
                        ->body('OTP verified. Record has been finalized.')
                        ->send();

                } else {
                    // 🛑 OTP timed out (Expired match handling)
                    $this->handleFailedOtp($dispatch, $enteredOtp, 'OTP Expired', 'The verification code has timed out. Please ask the patient to generate a fresh one.');
                }
            } else {
                // 🛑 OTP does not exist or matches a completely different user record
                $this->handleFailedOtp($dispatch, $enteredOtp, 'Invalid OTP', 'The OTP is invalid or does not match this patient.');
            }
        } else {
            // Log general creation event when no OTP field value is applied
            $dispatch->logs()->create([
                'performed_by' => auth()->id(),
                'action'       => 'created',
                'description'  => 'Dispatch record opened with no direct token validation processing applied.',
                'metadata'     => [
                    'ip_address' => request()->ip(),
                ],
            ]);
        }
    }

    /**
     * Centralized validation failure cleanup helper 
     */
    protected function handleFailedOtp(Dispatch $dispatch, ?string $enteredOtp, string $title, string $message): void
    {
        $dispatch->logs()->create([
            'performed_by' => auth()->id(),
            'action'       => 'otp_failed',
            'description'  => "Validation failed: {$title}.",
            'metadata'     => [
                'attempted_otp' => $enteredOtp,
                'ip_address'    => request()->ip(),
            ],
        ]);
        
        // Roll back transaction creation seamlessly
        $dispatch->delete();
        
        Notification::make()
            ->danger()
            ->title($title)
            ->body($message)
            ->send();
        
        $this->halt();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}