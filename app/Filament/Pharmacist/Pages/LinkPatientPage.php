<?php

namespace App\Filament\Pharmacist\Pages;

use App\Models\PharmacyOtp;
use App\Models\PharmacyUserLink;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

class LinkPatientPage extends Page
{
   
    protected static ?string $navigationLabel  = 'Link Patient';
    protected static ?string $title            = 'Link Patient via OTP';
    protected static ?int    $navigationSort   = 10;

    protected string $view = 'filament.pharmacist.pages.link-patient-page';

    public ?array $data = [];

    // ─────────────────────────────────────────────────────────────
    // Lifecycle
    // ─────────────────────────────────────────────────────────────

    public function mount(): void
    {
        $this->form->fill();
    }

    // ─────────────────────────────────────────────────────────────
    // Form  — only one field: the OTP the patient shares
    // ─────────────────────────────────────────────────────────────

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('otp_code')
                    ->label('Patient OTP Code')
                    ->placeholder('Enter 6-digit code shared by patient')
                    ->numeric()
                    ->required()
                    ->length(6)
                    ->autocomplete('off'),
            ])
            ->statePath('data');
    }

    // ─────────────────────────────────────────────────────────────
    // Actions
    // ─────────────────────────────────────────────────────────────

    protected function getFormActions(): array
    {
        return [
            Action::make('linkPatient')
                ->label('Verify & Link Patient')
                ->color('success')
                ->submit('linkPatient'),
        ];
    }

    // ─────────────────────────────────────────────────────────────
    // Handler
    // ─────────────────────────────────────────────────────────────
   public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
    public function linkPatient(): void
    {
        $data = $this->form->getState();

        // 1. Resolve the current pharmacist's pharmacy
        $pharmacy = auth()->user()?->pharmacy;

        if (! $pharmacy) {
            Notification::make()
                ->title('Pharmacy not found')
                ->body('Your account is not linked to any pharmacy.')
                ->danger()
                ->send();
            return;
        }

        // 2. Look up the OTP in pharmacy_otps table
        //    — not used, not expired, OTP value matches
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

        // 3. Identify the patient from the OTP record
        $patient = $otpRecord->user;

        if (! $patient) {
            Notification::make()
                ->title('Patient not found')
                ->body('No patient account is associated with this OTP.')
                ->danger()
                ->send();
            return;
        }

        // 4. Check if already linked to this pharmacy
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

        // 5. Create the link record
        PharmacyUserLink::create([
            'user_id'    => $patient->id,
            'pharmacy_id' => $pharmacy->id,
            'linked_at'  => now(),
        ]);

        // 6. Mark OTP as used so it cannot be reused
        $otpRecord->update(['used' => true]);

        // 7. Success
        Notification::make()
            ->title('Patient linked successfully')
            ->body("{$patient->name} is now linked to your pharmacy.")
            ->success()
            ->send();

        $this->form->fill();
    }
}