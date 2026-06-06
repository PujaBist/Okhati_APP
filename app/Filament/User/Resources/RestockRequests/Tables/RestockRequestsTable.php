<?php

namespace App\Filament\User\Resources\RestockRequests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;


class RestockRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('medicines_snapshot')
                    ->label('Requested Medicines')
                    ->html()
                    ->getStateUsing(function ($record) {
                        $items = $record->medicines_snapshot;
                        if (empty($items) || !is_array($items)) return 'No items';

                        return collect($items)->map(function ($item) {
                            $name = $item['medicine_name'] ?? 'Unknown';
                            $qty = $item['suggested_qty'] ?? 0;
                            return "<strong>{$name}</strong>: {$qty}";
                        })->implode('<br>');
                    }),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'fulfilled' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Requested Date')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}