<?php

namespace App\Filament\Pharmacist\Widgets;

use App\Models\PharmacyOtp;
use App\Models\PharmacyUserLink;
use Filament\Notifications\Notification;
use Filament\Widgets\Widget;

class LinkPatientWidget extends Widget
{
    protected string $view = 'filament.pharmacist.widgets.link-patient-widget';
 



    public $otp_code = '';

    public function verifyOtp(): void
    {
        $data = [
            'otp_code' => $this->otp_code,
        ];

        // 1. Resolve pharmacy
        $pharmacy = auth()->user()?->pharmacy;

        if (! $pharmacy) {
            Notification::make()
                ->title('Pharmacy not found')
                ->body('Your account is not linked to any pharmacy.')
                ->danger()
                ->send();
            return;
        }

        // 2. Validate OTP (same as your page)
        $otpRecord = PharmacyOtp::where('otp', $data['otp_code'])
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (! $otpRecord) {
            Notification::make()
                ->title('Invalid or expired OTP')
                ->body('The code does not match any active OTP. Ask the patient to generate a new one.')
                ->danger()
                ->send();
            return;
        }

        // 3. Get patient
        $patient = $otpRecord->user;

        if (! $patient) {
            Notification::make()
                ->title('Patient not found')
                ->body('No patient account is associated with this OTP.')
                ->danger()
                ->send();
            return;
        }

        // 4. Already linked check (same as page)
        $alreadyLinked = PharmacyUserLink::where('user_id', $patient->id)
            ->where('pharmacy_id', $pharmacy->id)
            ->exists();

        if ($alreadyLinked) {
            Notification::make()
                ->title('Already linked')
                ->body("{$patient->name} is already linked to your pharmacy.")
                ->warning()
                ->send();
            return;
        }

        // 5. Create link (same as page)
        PharmacyUserLink::create([
            'user_id' => $patient->id,
            'pharmacy_id' => $pharmacy->id,
            'linked_at' => now(),
        ]);

        // 6. Mark OTP used
        $otpRecord->update(['used' => true]);

        // 7. Success
        Notification::make()
            ->title('Patient linked successfully')
            ->body("{$patient->name} is now linked to your pharmacy.")
            ->success()
            ->send();

        // 8. Reset input (like form->fill())
        $this->otp_code = '';
    }
}