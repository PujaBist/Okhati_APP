<?php

namespace App\Filament\Resources\Pharmacies\Tables;

use App\Models\Pharmacy;
use App\Notifications\ProviderRegistrationProcessed;
use App\Notifications\ProviderSuspended;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Notification as NotificationFacade;

class PharmaciesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pharmacy_name')->searchable(),
                TextColumn::make('owner_name')->searchable(),
                TextColumn::make('phone')->searchable(),
                TextColumn::make('drug_license_number')->searchable(),
                TextColumn::make('pharmacist_registration_number')->searchable(),
                TextColumn::make('pan_vat_number')->searchable(),
                TextColumn::make('pharmacy_type')->badge(),
                IconColumn::make('profile_completed')->boolean(),
                IconColumn::make('is_approved')->boolean(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'success',
                        'suspended' => 'warning',
                        'revoked' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('approved_by')->numeric()->sortable(),
                TextColumn::make('approved_at')->dateTime()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->dateTime()->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('user.name')->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),

                Action::make('approve')
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->requiresConfirmation()
                    ->visible(fn(Pharmacy $record) => !$record->is_approved)
                    ->action(function (Pharmacy $record) {
                        $record->update([
                            'is_approved' => true,
                            'approved_by' => auth()->id(),
                            'approved_at' => now(),
                            'rejection_reason' => null,
                        ]);

                        $record->user?->notify(new ProviderRegistrationProcessed(approved: true));

                        Notification::make()->title('Pharmacy approved')->success()->send();
                    }),

                Action::make('reject')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->requiresConfirmation()
                    ->visible(fn(Pharmacy $record) => $record->is_approved !== false || $record->approved_at === null)
                    ->schema([
                        Textarea::make('rejection_reason')
                            ->label('Reason for rejection')
                            ->required()
                            ->maxLength(1000),
                    ])
                    ->action(function (Pharmacy $record, array $data) {
                        $record->update([
                            'is_approved' => false,
                            'approved_by' => auth()->id(),
                            'approved_at' => now(),
                            'rejection_reason' => $data['rejection_reason'],
                        ]);

                        $record->user?->notify(new ProviderRegistrationProcessed(
                            approved: false,
                            reason: $data['rejection_reason'],
                        ));

                        Notification::make()->title('Pharmacy rejected')->danger()->send();
                    }),

                Action::make('suspend')
                    ->color('warning')
                    ->icon('heroicon-o-pause-circle')
                    ->requiresConfirmation()
                    ->visible(fn(Pharmacy $record) => $record->status === 'active')
                    ->schema([
                        Textarea::make('suspension_reason')
                            ->label('Reason for suspension')
                            ->required()
                            ->maxLength(1000),
                    ])
                    ->action(function (Pharmacy $record, array $data) {
                        self::changeStatus($record, 'suspended', $data['suspension_reason'], revoked: false);
                        Notification::make()->title('Pharmacy suspended')->warning()->send();
                    }),

                Action::make('revoke')
                    ->color('danger')
                    ->icon('heroicon-o-no-symbol')
                    ->requiresConfirmation()
                    ->visible(fn(Pharmacy $record) => $record->status !== 'revoked')
                    ->schema([
                        Textarea::make('suspension_reason')
                            ->label('Reason for revocation')
                            ->required()
                            ->maxLength(1000),
                    ])
                    ->action(function (Pharmacy $record, array $data) {
                        self::changeStatus($record, 'revoked', $data['suspension_reason'], revoked: true);
                        Notification::make()->title('Pharmacy revoked')->danger()->send();
                    }),

                Action::make('reactivate')
                    ->color('success')
                    ->icon('heroicon-o-play-circle')
                    ->requiresConfirmation()
                    ->visible(fn(Pharmacy $record) => $record->status === 'suspended')
                    ->action(function (Pharmacy $record) {
                        $record->update([
                            'status' => 'active',
                            'suspension_reason' => null,
                            'suspended_by' => auth()->id(),
                            'suspended_at' => now(),
                        ]);

                        Notification::make()->title('Pharmacy reactivated')->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * Set the pharmacy's status, stamp the audit fields, and notify every
     * linked patient plus the owner — the "all linked users notified" fan-out.
     */
    protected static function changeStatus(Pharmacy $record, string $status, string $reason, bool $revoked): void
    {
        $record->update([
            'status' => $status,
            'suspension_reason' => $reason,
            'suspended_by' => auth()->id(),
            'suspended_at' => now(),
        ]);

        // All patients linked to this pharmacy (via pharmacy_user_links).
        NotificationFacade::send(
            $record->linkedPatients,
            new ProviderSuspended($record, revoked: $revoked)
        );

        // The owner gets a tailored message that includes the reason.
        $record->user?->notify(
            new ProviderSuspended($record, revoked: $revoked, isOwner: true, reason: $reason)
        );
    }
}