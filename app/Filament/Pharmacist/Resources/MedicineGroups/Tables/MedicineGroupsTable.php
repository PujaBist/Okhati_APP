<?php

namespace App\Filament\Pharmacist\Resources\MedicineGroups\Tables;

use App\Filament\Pharmacist\Actions\ShareWithPatientAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;

class MedicineGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Package Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'prescription' => 'info',
                        'bundle' => 'success',
                        default => 'gray'
                    }),

                IconColumn::make('is_reusable')
                    ->label('Reusable')
                    ->boolean(),

                TextColumn::make('items_count')
                    ->label('Medicines Included')
                    ->counts('items')
                    ->badge(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'prescription' => 'Prescription',
                        'bundle' => 'Bundle',
                    ]),
            ])
          ->actions([
    ShareWithPatientAction::shareGroup(),

    EditAction::make(),
    DeleteAction::make(),
])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }
}