<?php

namespace App\Filament\User\Resources\PatientInventories\Tables;

use App\Models\PatientInventory;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PatientInventoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('userMedicine.name')
                    ->label('Medicine')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                // CA-18
                TextColumn::make('current_stock')
                    ->label('Stock')
                    ->sortable()
                    ->suffix(' units'),

                // CA-19
                TextColumn::make('low_stock_threshold')
                    ->label('Threshold')
                    ->suffix(' units'),

                TextColumn::make('alert_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'critical' => 'danger',
                        'low'      => 'warning',
                        default    => 'success',
                    }),

                TextColumn::make('days_remaining')
                    ->label('Days Left')
                    ->placeholder('—'),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('alert_status')
                    ->options([
                        'normal'   => 'Normal',
                        'low'      => 'Low',
                        'critical' => 'Critical',
                    ]),
            ])
            ->recordActions([
                // CA-20: manual stock adjustment with history log
                Action::make('adjustStock')
                    ->label('Adjust Stock')
                    ->icon('heroicon-o-arrow-path')
                    ->color('info')
                    ->schema([
                        Select::make('direction')
                            ->label('Adjustment Type')
                            ->options([
                                'add'    => 'Add Stock (Refill)',
                                'remove' => 'Remove Stock (Correction)',
                            ])
                            ->default('add')
                            ->required()
                            ->live()
                            ->native(false),

                        TextInput::make('amount')
                            ->label('Quantity')
                            ->numeric()
                            ->required()
                            ->minValue(1),

                        Textarea::make('notes')
                            ->label('Notes (optional)')
                            ->maxLength(255),
                    ])
                    ->action(function (PatientInventory $record, array $data) {
                        $amount = $data['direction'] === 'remove'
                            ? -abs((int) $data['amount'])
                            : abs((int) $data['amount']);

                        $reason = $data['direction'] === 'remove' ? 'correction' : 'refill';

                        $record->adjustStock($amount, $reason, $data['notes'] ?? null);

                        Notification::make()
                            ->title('Stock updated')
                            ->body("New stock level: {$record->current_stock} units")
                            ->success()
                            ->send();
                    }),

                // View adjustment history
                Action::make('viewHistory')
                    ->label('History')
                    ->icon('heroicon-o-clock')
                    ->color('gray')
                    ->modalHeading('Stock Adjustment History')
                    ->modalContent(fn (PatientInventory $record) => view(
                        'filament.user.inventory.adjustment-history',
                        ['adjustments' => $record->adjustments]
                    ))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('alert_status', 'desc');
    }
}