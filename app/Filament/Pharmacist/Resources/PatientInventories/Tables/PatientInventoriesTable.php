<?php

namespace App\Filament\Pharmacist\Resources\PatientInventories\Tables;

use App\Models\PatientInventory;
use App\Models\RestockRequest;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action; // Use this import
use Filament\Tables\Grouping\Group;
use Filament\Notifications\Notification;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms;

class PatientInventoriesTable
{
    public static function configure(Table $table): Table
    {
        $userId = request()->query('tableFilters')['user_id']['value'] ?? null;

        return $table
            ->query(
                PatientInventory::query()
                    ->with(['user', 'medicine'])
                    ->when($userId, fn ($query) => $query->where('user_id', $userId))
            )
            ->groups([Group::make('user.name')->label('Patient')])
            ->defaultGroup('user.name')
            ->columns([
                TextColumn::make('medicine.name')->label('Medication')->weight('bold')->searchable(),
                TextColumn::make('current_stock')->label('Stock On-Hand')->badge()
                    ->color(fn ($record) => $record->isCritical() ? 'danger' : ($record->isLowStock() ? 'warning' : 'success')),
                TextColumn::make('alert_status')->label('Alert Level')->badge(),
            ])
            ->filters([
                SelectFilter::make('user_id')->label('Patient')->relationship('user', 'name')->default($userId), 
            ])
            ->actions([
                // 1. Initiate Request (Only visible if stock is low)
                \Filament\Actions\Action::make('initiateRequest')
                    ->label('Initiate') 
                    ->icon('heroicon-o-paper-airplane')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->visible(fn (PatientInventory $record) => $record->isLowStock() || $record->isCritical())
                    ->disabled(fn ($record) => RestockRequest::where('user_id', $record->user_id)->where('status', 'pending')->exists())
                    ->action(fn ($record) => RestockRequest::create([
                        'pharmacy_id' => $record->pharmacy_id,
                        'user_id' => $record->user_id,
                        'status' => 'pending',
                        'medicines_snapshot' => [['medicine_name' => $record->medicine->name, 'current_stock' => $record->current_stock]],
                    ])),

                // 2. Direct Restock (Always available if stock is low)
                \Filament\Actions\Action::make('restock')
                    ->label('Restock')
                    ->icon('heroicon-o-truck')
                    ->color('primary')
                    ->visible(fn (PatientInventory $record) => $record->isLowStock() || $record->isCritical())
                    ->form([
                        Forms\Components\TextInput::make('quantity_to_dispatch')->numeric()->required(),
                        Forms\Components\TextInput::make('frequency')->required(),
                        Forms\Components\TextInput::make('dosage_time')->required(),
                        Forms\Components\Textarea::make('prescription_details')->required(),
                        Forms\Components\DateTimePicker::make('dispatch_date_time')->default(now())->required(),
                        Forms\Components\Textarea::make('notes'),
                        Forms\Components\TextInput::make('otp_input')->label('OTP (Optional)')->numeric(),
                    ])
                    ->action(function (PatientInventory $record, array $data) {
                        $restock = RestockRequest::create(array_merge($data, [
                            'pharmacy_id' => $record->pharmacy_id,
                            'user_id'     => $record->user_id,
                            'status'      => 'fulfilled',
                            'medicines_snapshot' => [['medicine_name' => $record->medicine->name, 'current_stock' => $record->current_stock]],
                        ]));

                        $restock->fulfill();
                        Notification::make()->success()->title('Restock Successful')->send();
                    }),
            ]);
    }
}