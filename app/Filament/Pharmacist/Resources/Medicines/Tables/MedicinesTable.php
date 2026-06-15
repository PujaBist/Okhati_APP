<?php
namespace App\Filament\Pharmacist\Resources\Medicines\Tables;


use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MedicinesTable

{

// In MedicineResource.php



    public static function configure(Table $table): Table
    {
        return $table
            ->columns([                
                TextColumn::make('name')->searchable(),
                TextColumn::make('generic_name')->searchable(),
                TextColumn::make('classification')->searchable(),
                TextColumn::make('manufacturer')->searchable(),
                TextColumn::make('price')->money()->sortable(),
                TextColumn::make('stock')->numeric()->sortable(),
                TextColumn::make('expiry_date')->date()->sortable(),
                TextColumn::make('batch_no')->searchable(),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                // ✅ Added Approval Action
                Action::make('approve')
                    ->label('approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(fn ($record) => $record->update(['status' => 'approved']))
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === 'pending' && auth()->user()->hasRole('admin')),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}