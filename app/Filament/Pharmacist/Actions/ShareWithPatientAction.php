<?php

namespace App\Filament\Pharmacist\Actions;

use App\Models\Medicine;
use App\Models\MedicineGroup;
use App\Models\PharmacyUserLink;
use App\Models\SharedMedicineRequest;
use App\Notifications\MedicineSharedNotification;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;

use Illuminate\Database\Eloquent\Model;

class ShareWithPatientAction
{
    /**
     * SP-09: Share a single medicine with a linked patient.
     */
    public static function shareMedicine(): Action
    {
        return Action::make('shareWithPatient')
            ->label('Share with Patient')
            ->icon('heroicon-o-share')
            ->color('primary')
            ->form(fn() => self::shareForm())
            ->action(fn(Medicine $record, array $data) => self::createRequest(
                shareable: $record,
                shareableType: 'medicine',
                data: $data,
            ));
    }

    /**
     * SP-10: Share a medicine group with a linked patient.
     */
    public static function shareGroup(): Action
    {
        return Action::make('shareWithPatient')
            ->label('Share with Patient')
            ->icon('heroicon-o-share')
            ->color('primary')
            ->form(fn() => self::shareForm())
            ->action(fn(MedicineGroup $record, array $data) => self::createRequest(
                shareable: $record,
                shareableType: 'group',
                data: $data,
            ));
    }

    /**
     * Shared form — select linked patient.
     */
    private static function shareForm(): array
    {
        return [
            Select::make('user_id')
                ->label('Select Patient')
                ->options(function () {
                    $pharmacyId = auth()->user()->pharmacy?->id;
                    if (!$pharmacyId)
                        return [];

                    return PharmacyUserLink::where('pharmacy_id', $pharmacyId)
                        ->with('user')
                        ->get()
                        ->pluck('user.name', 'user.id');
                })
                ->searchable()
                ->required()
                ->native(false)
                ->helperText('Only patients linked to your pharmacy are shown.'),

            Textarea::make('note')
                ->label('Note to Patient (optional)')
                ->maxLength(500)
                ->placeholder('e.g., Take these medicines as prescribed after surgery.'),
        ];
    }

    /**
     * Create the SharedMedicineRequest and notify the patient.
     */
    private static function createRequest(Model $shareable, string $shareableType, array $data): void
    {
        $pharmacyId = auth()->user()->pharmacy?->id;

        if (!$pharmacyId) {
            Notification::make()
                ->title('No pharmacy linked')
                ->body('Your account is not linked to a pharmacy.')
                ->danger()
                ->send();
            return;
        }

        // CA-29: create the share request
        $request = SharedMedicineRequest::create([
            'pharmacy_id' => $pharmacyId,
            'shared_by' => auth()->id(),
            'user_id' => $data['user_id'],
            'shareable_type' => $shareableType,
            'shareable_id' => $shareable->id,
            'status' => 'pending',
            'shared_at' => now(),
            'patient_message' => $data['note'] ?? null,
        ]);

        // CA-29: notify the patient via email + database
$patient = $request->user;
$patient?->notify(new MedicineSharedNotification($request));

// CA-29: send Filament bell notification
MedicineSharedNotification::sendFilamentNotification($request);

Notification::make()
    ->title('Shared successfully')
    ->body("Sent to {$patient?->name}. They will be notified to accept or reject.")
    ->success()
    ->send();
    }
}