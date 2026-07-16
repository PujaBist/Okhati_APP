<?php

namespace App\Filament\User\Resources\RestockRequests\Tables;

use App\Models\RestockRequest;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RestockRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pharmacy.name')
                    ->label('From Pharmacy')
                    ->searchable()
                    ->weight('semibold'),

                TextColumn::make('medicines_snapshot')
                    ->label('Medicines')
                    ->html()
                    ->getStateUsing(function ($record) {
                        $items = $record->medicines_snapshot;
                        if (empty($items) || ! is_array($items)) return '—';

                        return collect($items)->map(function ($item) {
                            $name = $item['medicine_name'] ?? 'Unknown';
                            $qty  = $item['suggested_qty'] ?? 0;
                            return "<strong>{$name}</strong>: {$qty} units";
                        })->implode('<br>');
                    }),

                TextColumn::make('quantity_to_dispatch')
                    ->label('Quantity')
                    ->suffix(' units'),

                // CA-21: status
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'pending'   => 'warning',
                        'approved'  => 'success',
                        'rejected'  => 'danger',
                        'fulfilled' => 'info',
                        default     => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Requested')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending'   => 'Pending',
                        'approved'  => 'Approved',
                        'rejected'  => 'Rejected',
                        'fulfilled' => 'Fulfilled',
                    ]),
            ])
            ->recordActions([
                // CA-21: approve restock request with consent
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (RestockRequest $record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->modalHeading('Approve Restock Request?')
                    ->modalDescription('The pharmacy will be notified and will arrange delivery.')
                    ->action(function (RestockRequest $record) {
                        $record->approve();

                        Notification::make()
                            ->title('Restock approved')
                            ->body('The pharmacy has been notified.')
                            ->success()
                            ->send();
                    }),

                // CA-21: reject restock request
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (RestockRequest $record) => $record->status === 'pending')
                    ->form([
                        Textarea::make('reason')
                            ->label('Reason for rejection (optional)')
                            ->maxLength(500),
                    ])
                    ->action(function (RestockRequest $record, array $data) {
                        $record->reject($data['reason'] ?? null);

                        Notification::make()
                            ->title('Restock rejected')
                            ->body('The pharmacy has been notified.')
                            ->warning()
                            ->send();
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('No restock requests')
            ->emptyStateDescription('When a pharmacy sends you a restock request, it will appear here for your approval.')
            ->emptyStateIcon('heroicon-o-arrow-path');
    }
}