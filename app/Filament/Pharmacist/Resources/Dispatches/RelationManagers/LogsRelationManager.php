<?php

namespace App\Filament\Pharmacist\Resources\Dispatches\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class LogsRelationManager extends RelationManager
{
    protected static string $relationship = 'logs';
    
    protected static ?string $recordTitleAttribute = 'action';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('action')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'otp_generated' => 'info',
                        'otp_verified' => 'success',
                        'otp_failed' => 'danger',
                        'completed' => 'success',
                        'cancelled' => 'warning',
                        'updated' => 'gray',
                        default => 'gray',
                    }),
                
                Tables\Columns\TextColumn::make('performedBy.name')
                    ->label('Performed By')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('description')
                    ->wrap()
                    ->limit(50),
                
                Tables\Columns\TextColumn::make('metadata')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'View Details' : 'N/A')
                    ->color('info')
                    ->tooltip(fn ($state) => $state ? json_encode($state, JSON_PRETTY_PRINT) : null),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime('M d, Y h:i A')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->bulkActions([
                //
            ]);
    }
}
