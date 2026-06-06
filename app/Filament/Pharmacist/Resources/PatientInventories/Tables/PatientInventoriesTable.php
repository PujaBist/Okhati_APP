<?php

namespace App\Filament\Pharmacist\Resources\PatientInventories\Tables;

// 🚀 FIXED IMPORTS: Kept structured exactly like your file, but pointing to the correct 'Tables' directories




use Filament\Actions\Action;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

use Filament\Notifications\Notification;
use App\Models\PatientInventory;
use App\Models\RestockRequest;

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

                TextColumn::make('user.phone')
                    ->label('Phone')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('medicine.name')
                    ->label('Medication')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('frequency')
                    ->label('Frequency')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->toggleable(),

                TextColumn::make('current_stock')
                    ->label('Stock On-Hand')
                    ->badge()
                    ->alignCenter()
                    ->color(fn ($record) => match($record->alert_status) {
                        'critical' => 'danger',
                        'low' => 'warning',
                        default => 'success',
                    })
                    ->formatStateUsing(fn ($state) => $state . ' units')
                    ->sortable(),
                
                TextColumn::make('days_remaining')
                    ->label('Days Left')
                    ->alignCenter()
                    ->suffix(' days')
                    ->color(fn ($state) => match (true) {
                        $state <= 3 => 'danger',
                        $state <= 7 => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
                
                TextColumn::make('alert_status')
                    ->label('Alert')
                    ->badge()
                    ->alignCenter()
                    ->color(fn (string $state): string => match ($state) {
                        'critical' => 'danger',
                        'low' => 'warning',
                        'normal' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable(),

                TextColumn::make('low_stock_threshold')
                    ->label('Threshold')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('alert_status')
                    ->label('Alert Status')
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
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->acknowledge();
                        
                        Notification::make()
                            ->success()
                            ->title('Alert Acknowledged')
                            ->body('The low stock alert has been acknowledged.')
                            ->send();
                    }),
                
                EditAction::make(),

                // 🚀 SP-14: DISPATCH SNAPSTOCK LEDGER ENTRIES
                Action::make('requestRestock')
                    // 🔄 FIXED LOGIC: Changes the button label based on the pending status dynamically
                    ->label(function ($record) {
                        $pharmacyId = auth()->user()->corporate_profile_id ?? auth()->user()->pharmacy_id;
                        
                        $isPending = RestockRequest::where('pharmacy_id', $pharmacyId)
                            ->where('user_id', $record->user_id)
                            ->where('status', 'pending')
                            ->exists();

                        return $isPending ? 'Restock Pending' : 'Initiate Restock';
                    })
                    ->icon('heroicon-o-paper-airplane')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Send Restock Request')
                    ->modalDescription("This will capture a snapshot of this patient's current low-stock medications and send an approval request to their account.")
                    
                    // 🔒 LOCK LOGIC: Locks down the button immediately if a pending request is found
                    ->disabled(function ($record) {
                        $pharmacyId = auth()->user()->corporate_profile_id ?? auth()->user()->pharmacy_id;

                        return RestockRequest::where('pharmacy_id', $pharmacyId)
                            ->where('user_id', $record->user_id)
                            ->where('status', 'pending')
                            ->exists();
                    })

                    ->action(function ($record) {
                        $userId = $record->user_id;
                        $pharmacyId = auth()->user()->corporate_profile_id ?? auth()->user()->pharmacy_id;

                        // Find any products sitting at or below safe operational thresholds
                        $lowStockItems = PatientInventory::where('user_id', $userId)
                            ->where('pharmacy_id', $pharmacyId)
                            ->whereColumn('current_stock', '<=', 'low_stock_threshold')
                            ->with('medicine')
                            ->get()
                            ->map(function ($item) {
                                return [
                                    'inventory_id'  => $item->id,
                                    'medicine_name' => $item->medicine?->name ?? 'Unknown Medication',
                                    'current_stock' => $item->current_stock,
                                    'suggested_qty' => 30,
                                ];
                            })
                            ->toArray();

                        // Guard Rail: Prevent logging blank documents
                        if (empty($lowStockItems)) {
                            Notification::make()
                                ->title('Patient inventory is fully stocked')
                                ->warning()
                                ->send();
                            return;
                        }

                        // Write data snapshot payload matching model parameters cleanly
                        RestockRequest::create([
                            'pharmacy_id'        => $pharmacyId,
                            'user_id'            => $userId,
                            'status'             => 'pending',
                            'notified_at'        => now(),
                            'medicines_snapshot' => $lowStockItems,
                        ]);

                        Notification::make()
                            ->title('Restock snapshot dispatched to patient')
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }
}