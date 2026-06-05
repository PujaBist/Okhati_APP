<?php

namespace App\Filament\Pharmacist\Resources\Dispatches\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DispatchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('dose.medicine.name')
                    ->label('Medicine')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('dose.frequency')
                    ->label('Frequency')
                    ->badge()
                    ->sortable(),
                
                TextColumn::make('user.name')
                    ->label('Patient')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('quantity')
                    ->numeric()
                    ->sortable(),
                
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'verified' => 'success',
                        'completed' => 'info',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                
                TextColumn::make('dispatchedBy.name')
                    ->label('Dispatched By')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                
                TextColumn::make('pharmacy.name')
                    ->label('Pharmacy')
                    ->searchable()
                    ->toggleable(),
                
                TextColumn::make('dispatch_datetime')
                    ->label('Dispatch Date')
                    ->dateTime()
                    ->sortable(),
                
                TextColumn::make('otp_verified_at')
                    ->label('OTP Verified')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
