<?php

namespace App\Filament\User\Resources\UserMedicines\Tables;

use App\Models\UserMedicine;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UserMedicinesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')
                    ->label('')
                    ->disk('public')
                    ->circular()
                    ->extraImgAttributes(fn ($record) => [
                        'loading' => 'lazy',
                        'src' => $record->photo
                            ? \Illuminate\Support\Facades\Storage::disk('public')->url($record->photo) . '?v=' . $record->updated_at?->timestamp
                            : null,
                    ])
                    ->defaultImageUrl(url('/images/medicine-placeholder.png')),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                TextColumn::make('dosage')
                    ->placeholder('—'),

                TextColumn::make('frequency_label')
                    ->label('Frequency')
                    ->badge()
                    ->color('info'),

                TextColumn::make('start_date')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->date('d M Y')
                    ->placeholder('Ongoing')
                    ->sortable(),

                // CA-07: status
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active'    => 'success',
                        'paused'    => 'warning',
                        'completed' => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'active'    => 'Active',
                        'paused'    => 'Paused',
                        'completed' => 'Completed',
                    ]),

                SelectFilter::make('frequency_unit')
                    ->options([
                        'daily'   => 'Daily',
                        'weekly'  => 'Weekly',
                        'monthly' => 'Monthly',
                    ]),
            ])
            ->recordActions([
                // CA-08: mark as taken
                Action::make('markTaken')
                    ->label('Mark Taken')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (UserMedicine $record) => $record->status === 'active')
                    ->action(function (UserMedicine $record) {
                        $record->markTaken();

                        Notification::make()
                            ->title('Marked as taken')
                            ->success()
                            ->send();
                    }),

                // CA-09: skip with reason
                Action::make('skipDose')
                    ->label('Skip')
                    ->icon('heroicon-o-x-circle')
                    ->color('warning')
                    ->visible(fn (UserMedicine $record) => $record->status === 'active')
                    ->schema([
                        Textarea::make('reason')
                            ->label('Reason for skipping')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->action(function (UserMedicine $record, array $data) {
                        $record->markSkipped($data['reason']);

                        Notification::make()
                            ->title('Dose skipped')
                            ->body('Recorded with reason — not counted as missed.')
                            ->warning()
                            ->send();
                    }),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}