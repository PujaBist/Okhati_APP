<?php

namespace App\Filament\User\Pages;

use App\Models\PharmacyOtp;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class GenerateOtpPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = null;
    protected static ?string $navigationLabel               = 'Generate OTP';
    protected static ?string $title                         = 'Generate OTP';
    protected static ?int    $navigationSort                = 1;

    protected string $view = 'filament.user.pages.generate-otp-page';

    public ?string $generatedOtp = null;
    public ?string $expiresAt    = null;

    // ─────────────────────────────────────────────────────────
    // Header action — single button, no form
    // ─────────────────────────────────────────────────────────

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generateOtp')
                ->label('Generate OTP')
                ->color('primary')
                ->action('generateOtp'),
        ];
    }

    // ─────────────────────────────────────────────────────────
    // Handler
    // ─────────────────────────────────────────────────────────

    public function generateOtp(): void
    {
        $user = auth()->user();

        // Invalidate any existing unused OTPs for this user
        PharmacyOtp::where('user_id', $user->id)
            ->where('used', false)
            ->update(['used' => true]);

        // Generate fresh 6-digit OTP — expires in 5 minutes
        $otp       = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(5);

        // Save into pharmacy_otps table
        PharmacyOtp::create([
            'user_id'     => $user->id,
            'pharmacy_id' => null,
            'otp'         => $otp,
            'expires_at'  => $expiresAt,
            'used'        => false,
        ]);

        // Display on screen
        $this->generatedOtp = $otp;
        $this->expiresAt    = $expiresAt->format('H:i');

        Notification::make()
            ->title('OTP generated successfully')
            ->success()
            ->send();
    }
}
