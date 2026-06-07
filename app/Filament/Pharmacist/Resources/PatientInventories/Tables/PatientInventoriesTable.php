<?php

namespace App\Filament\Pharmacist\Resources\PatientInventories\Tables;

use App\Models\PatientInventory;
use App\Models\RestockRequest;
use Filament\Actions\Action;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;



use Filament\Notifications\Notification;

class PatientInventoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(PatientInventory::query()->with(['user', 'approver']))
            ->columns([
                TextColumn::make('user.name')
                    ->label('Patient Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('approver.name')
                    ->label('Verified By')
                    ->default('Pending')
                    ->sortable(),

                TextColumn::make('medicine.name')
                    ->label('Medication')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('current_stock')
                    ->label('Stock On-Hand')
                    ->badge()
                    ->alignCenter()
                    ->color(fn ($record) => match($record->alert_status) {
                        'critical' => 'danger',
                        'low' => 'warning',
                        default => 'success',
                    })
                    ->formatStateUsing(fn ($state) => $state . ' units'),

                TextColumn::make('alert_status')
                    ->label('Alert')
                    ->badge(),
            ])
            ->filters([
                SelectFilter::make('alert_status')
                    ->options([
                        'critical' => 'Critical',
                        'low' => 'Low',
                        'normal' => 'Normal',
                    ]),
            ])
            ->actions([
                Action::make('acknowledge')
                    ->label('Acknowledge')
                    ->icon('heroicon-o-check')
                    ->color('info')
                    ->visible(fn ($record) => in_array($record->alert_status, ['critical', 'low']) && !$record->alert_acknowledged_at)
                    ->action(function ($record) {
                        $record->acknowledge();
                        Notification::make()->success()->title('Alert Acknowledged')->send();
                    }),
                
                EditAction::make(),

                Action::make('requestRestock')
                    ->label(fn ($record) => RestockRequest::where('user_id', $record->user_id)->where('status', 'pending')->exists() ? 'Restock Pending' : 'Initiate Restock')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Send Restock Request')
                    ->modalDescription("This will capture a snapshot of this patient's current low-stock medications.")
                    ->disabled(fn ($record) => RestockRequest::where('user_id', $record->user_id)->where('status', 'pending')->exists())
                    ->action(function ($record) {
                        $userId = $record->user_id;
                        $pharmacyId = auth()->user()->corporate_profile_id ?? auth()->user()->pharmacy_id;

                        $lowStockItems = PatientInventory::where('user_id', $userId)
                            ->where('pharmacy_id', $pharmacyId)
                            ->whereColumn('current_stock', '<=', 'low_stock_threshold')
                            ->with('medicine')
                            ->get()
                            ->map(fn ($item) => [
                                'inventory_id'  => $item->id,
                                'medicine_name' => $item->medicine?->name ?? 'Unknown',
                                'current_stock' => $item->current_stock,
                            ])->toArray();

                        if (empty($lowStockItems)) {
                            Notification::make()->title('Patient inventory is fully stocked')->warning()->send();
                            return;
                        }

                        RestockRequest::create([
                            'pharmacy_id'        => $pharmacyId,
                            'user_id'            => $userId,
                            'status'             => 'pending',
                            'notified_at'        => now(),
                            'medicines_snapshot' => $lowStockItems,
                        ]);

                        Notification::make()->title('Restock snapshot dispatched')->success()->send();
                    }),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }
}