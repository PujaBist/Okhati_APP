<?php

namespace App\Filament\Pharmacist\Pages;

use App\Models\PharmacyUserLink;
use App\Models\RestockRequest;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LinkedPatientsPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = null;
    protected static ?string $navigationLabel               = 'Linked Patients';
    protected static ?string $title                         = 'Linked Patients';
    protected static ?int    $navigationSort                = 11;

    protected string $view = 'filament.pharmacist.pages.linked-patients-page';

    // ─────────────────────────────────────────────────────────────
    // Header actions
    // ─────────────────────────────────────────────────────────────
/* 
    protected function getHeaderActions(): array
    {
        return [
            Action::make('linkPatient')
                ->label('+ Link Patient')
                ->color('success')
                ->url(LinkPatientPage::getUrl()),
        ];
    }
 */
    // ─────────────────────────────────────────────────────────────
    // Table
    // ─────────────────────────────────────────────────────────────

    public function table(Table $table): Table
    {
        $pharmacyId = auth()->user()?->pharmacy?->id;

        return $table
            ->query(
                PharmacyUserLink::query()
                    ->with(['user', 'user.doses.medicine'])
                    ->when($pharmacyId, fn (Builder $q) => $q->where('pharmacy_id', $pharmacyId))
            )
            ->columns([

                // ── Patient Details ──────────────────────────
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Patient Details')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (PharmacyUserLink $record): string =>
                        implode('  ·  ', array_filter([
                            $record->user?->phone,
                            'Linked: ' . ($record->linked_at?->format('d M Y') ?? '—'),
                        ]))
                    ),

                // ── Medicines & Availability ─────────────────
                Tables\Columns\TextColumn::make('medicines')
                    ->label('Medicines & Availability')
                    ->getStateUsing(function (PharmacyUserLink $record): string {
                        $doses = $record->user?->doses;

                        if (! $doses || $doses->isEmpty()) {
                            return 'No active prescriptions';
                        }

                        return $doses->map(function ($dose) {
                            $name   = $dose->medicine?->name ?? 'Unknown';
                            $stock  = $dose->stock;
                            $needed = 10;
                            $flag   = $stock < $needed ? ' ⚠' : '';
                            return "{$name} (Stock: {$stock}, Needed: {$needed}){$flag}";
                        })->implode("\n");
                    })
                    ->wrap(),

                // ── Linked On ────────────────────────────────
                Tables\Columns\TextColumn::make('linked_at')
                    ->label('Linked On')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('linked_at', 'desc')
            ->striped()
            ->searchable()
            ->paginated([10, 25, 50])
            ->emptyStateHeading('No patients linked yet')
            ->emptyStateDescription('Use "+ Link Patient" to add a patient via OTP.')
            ->recordActions([

                // ── Notify Patient (Restock) ──────────────────
                \Filament\Actions\Action::make('restock')
                    ->label('Notify Patient')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Send Restock Notification')
                    ->modalDescription(fn (PharmacyUserLink $record): string =>
                        'Send a low-stock notification to ' . ($record->user?->name ?? 'this patient') . '? They will be informed which medicines need restocking.'
                    )
                    ->modalSubmitActionLabel('Yes, Send Notification')
                    // Show only when stock is low AND no pending restock request exists
                    ->visible(function (PharmacyUserLink $record) use ($pharmacyId): bool {
                        $hasLowStock = $record->user?->doses
                            ?->contains(fn ($dose) => $dose->stock < 10) ?? false;

                        if (! $hasLowStock) return false;

                        $hasPending = RestockRequest::where('pharmacy_id', $pharmacyId)
                            ->where('user_id', $record->user_id)
                            ->where('status', 'pending')
                            ->exists();

                        return ! $hasPending;
                    })
                    ->action(function (PharmacyUserLink $record) use ($pharmacyId): void {
                        $patient = $record->user;

                        // Build snapshot of low-stock medicines
                        $lowMedicines = $patient?->doses
                            ->filter(fn ($dose) => $dose->stock < 10)
                            ->map(fn ($dose) => [
                                'medicine' => $dose->medicine?->name ?? 'Unknown',
                                'stock'    => $dose->stock,
                                'needed'   => 10,
                            ])->values()->toArray();

                        // Create restock request record
                        RestockRequest::create([
                            'pharmacy_id'        => $pharmacyId,
                            'user_id'            => $patient->id,
                            'status'             => 'pending',
                            'notified_at'        => now(),
                            'medicines_snapshot' => $lowMedicines,
                        ]);

                        // Send Filament notification to the patient
                        $medicineList = collect($lowMedicines)
                            ->map(fn ($m) => "{$m['medicine']} (Stock: {$m['stock']}, Needed: {$m['needed']})")
                            ->implode(', ');

                        Notification::make()
                            ->title('Low Stock Alert Sent')
                            ->body("Notified {$patient?->name} about: {$medicineList}")
                            ->success()
                            ->sendToDatabase($patient)
                            ->send();
                    }),

                // ── Unlink ────────────────────────────────────
                \Filament\Actions\Action::make('unlink')
                    ->label('Unlink')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Unlink Patient')
                    ->modalDescription(fn (PharmacyUserLink $record): string =>
                        'Remove ' . ($record->user?->name ?? 'this patient') . ' from your pharmacy? You will lose access to their medicine data.'
                    )
                    ->modalSubmitActionLabel('Yes, Unlink')
                    ->action(function (PharmacyUserLink $record): void {
                        $name = $record->user?->name ?? 'Patient';
                        $record->delete();
                        Notification::make()
                            ->title("{$name} has been unlinked.")
                            ->success()
                            ->send();
                    }),
            ]);
    }
}