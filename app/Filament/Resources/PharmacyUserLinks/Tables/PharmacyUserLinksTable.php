<?php

namespace App\Filament\Resources\PharmacyUserLinks\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PharmacyUserLinksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('pharmacy.pharmacy_name')
                    ->label('Provider (pharmacy)')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('pharmacy.status')
                    ->label('Provider status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'active' => 'success',
                        'suspended' => 'warning',
                        'revoked' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('linked_at')
                    ->label('Linked on')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('—'),
            ])
            ->defaultSort('linked_at', 'desc');
    }
}