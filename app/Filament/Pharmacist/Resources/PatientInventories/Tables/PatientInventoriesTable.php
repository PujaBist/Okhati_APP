<?php

namespace App\Filament\Pharmacist\Resources\PatientInventories\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
// 🚀 MATCHING YOUR WORKING STRUCTURE: Importing from Filament\Actions
use Filament\Actions\EditAction;
use Filament\Actions\DeleteBulkAction;

class PatientInventoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Patient Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('medicine.name')
                    ->label('Medication')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('current_stock')
                    ->label('Stock On-Hand')
                    ->badge()
                    ->alignCenter()
                    ->color(fn ($record) => $record->current_stock <= $record->low_stock_threshold ? 'danger' : 'success')
                    ->sortable(),

                TextColumn::make('low_stock_threshold')
                    ->label('Low Threshold')
                    ->alignCenter()
                    ->sortable(),
            ])
            ->filters([
                // Space for custom table filters if needed later
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }
}