<?php

namespace App\Filament\Pharmacist\Resources\Dispatches\Pages;

use App\Filament\Pharmacist\Resources\Dispatches\DispatchResource;
use App\Models\DispatchLog;
use App\Models\PharmacyOtp; // 🚀 Import your Otp model here
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Carbon\Carbon;

class ViewDispatch extends ViewRecord
{
    protected static string $resource = DispatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // 🔒 CUSTOM PATIENT PORTAL OTP VERIFIER
            Action::make('verifyOtp')
                ->label('Verify Patient OTP')
                ->icon('heroicon-o-shield-check')
                ->color('success')
                ->visible(fn ($record) => $record && $record->status === 'pending')
                ->form([
                    TextInput::make('entered_otp')
                        ->label('6-Digit Code From Patient Screen')
                        ->placeholder('000000')
                        ->length(6)
                        ->required()
                        ->numeric(),
                ])
                ->action(function (array $data) {
                    $patientId = $this->record->user_id;

                    // 🔍 Search cleanly for an active matching row based solely on user and code data strings
                    $validOtpRecord = PharmacyOtp::where('user_id', $patientId)
                        ->where('otp', $data['entered_otp'])
                        ->where('used', false)
                        ->first();

                    // If found, compute exact timestamp differences via PHP engine components instead of raw SQL
                    if ($validOtpRecord && ! Carbon::parse($validOtpRecord->expires_at)->isPast()) {
                        
                        // 1. Burn the token instantly so it can never be reused
                        $validOtpRecord->update([
                            'used' => true,
                            'pharmacy_id' => $this->record->pharmacy_id // Link it to current pharmacy location
                        ]);

                        // 2. Mark the order dispatch record complete
                        $this->record->update([
                            'status' => 'completed',
                            'otp_verified_at' => now(),
                        ]);

                        // 📝 Write down audit trace details securely
                        DispatchLog::create([
                            'dispatch_id'  => $this->record->id,
                            'performed_by' => auth()->id(),
                            'action'       => 'otp_verified_success',
                            'description'  => "Medication successfully handed over using user-generated portal token.",
                            'metadata'     => [
                                'pharmacist_name' => auth()->user()->name,
                                'patient_id'      => $patientId,
                                'patient_name'    => $this->record->user?->name ?? 'Unknown Patient',
                                'medicine_name'   => $this->record->dose?->medicine?->name ?? 'Unknown Medicine',
                                'quantity'        => $this->record->quantity,
                                'verified_at'     => now()->toDateTimeString(),
                            ],
                        ]);

                        Notification::make()
                            ->title('OTP Verified Successfully')
                            ->body('Transaction completed. Stock has been adjusted.')
                            ->success()
                            ->send();

                        $this->refreshFormData(['status', 'otp_verified_at', 'dispatchLogs']);
                            
                    } else {
                        // 🛑 OPTIONAL SYSTEM AUTO LOG TRACKING FOR ATTEMPT FAILURES
                        try {
                            DispatchLog::create([
                                'dispatch_id'  => $this->record->id,
                                'performed_by' => auth()->id(),
                                'action'       => 'otp_failed',
                                'description'  => "An invalid or expired code attempt occurred.",
                                'metadata'     => [
                                    'attempted_otp' => $data['entered_otp'],
                                    'ip_address'    => request()->ip()
                                ]
                            ]);
                        } catch (\Exception $e) {
                            // Suppress background trace logs if database engine table is clear
                        }

                        Notification::make()
                            ->title('Verification Failed')
                            ->body('The code entered is invalid, already expired, or belongs to a different patient.')
                            ->danger()
                            ->send();
                    }
                }),

            EditAction::make(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        // Keep your exact same infolist layout method block intact below here...
        return $schema;
    }
}