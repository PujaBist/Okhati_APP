<?php

namespace App\Filament\Resources\Pharmacies\Tables;

use App\Models\Pharmacy;
use App\Notifications\ProviderRegistrationProcessed;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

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
                    // Only show on pharmacies not already approved.
                    ->visible(fn (Pharmacy $record) => ! $record->is_approved)
                    ->action(function (Pharmacy $record) {
                        $record->update([
                            'is_approved'     => true,
                            'approved_by'     => auth()->id(),
                            'approved_at'     => now(),
                            'rejection_reason' => null,
                        ]);

                        // Notify the pharmacy's owner (the user), if one is linked.
                        $record->user?->notify(
                            new ProviderRegistrationProcessed(approved: true)
                        );

                        Notification::make()->title('Pharmacy approved')->success()->send();
                    }),

                Action::make('reject')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->requiresConfirmation()
                    ->visible(fn (Pharmacy $record) => $record->is_approved !== false || $record->approved_at === null)
                    ->schema([
                        Textarea::make('rejection_reason')
                            ->label('Reason for rejection')
                            ->required()
                            ->maxLength(1000),
                    ])
                    ->action(function (Pharmacy $record, array $data) {
                        $record->update([
                            'is_approved'      => false,
                            'approved_by'      => auth()->id(),
                            'approved_at'      => now(),
                            'rejection_reason' => $data['rejection_reason'],
                        ]);

                        $record->user?->notify(
                            new ProviderRegistrationProcessed(
                                approved: false,
                                reason: $data['rejection_reason'],
                            )
                        );

                        Notification::make()->title('Pharmacy rejected')->danger()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}