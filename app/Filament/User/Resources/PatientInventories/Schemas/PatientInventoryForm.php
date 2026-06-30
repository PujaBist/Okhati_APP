<?php

namespace App\Filament\User\Resources\PatientInventories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class PatientInventoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Inventory Setup')
                    ->columns(2)
                    ->components([
                        // CA-18: choose which of the user's own tracked medicines this inventory is for
                        Select::make('medicine_id')
                            ->label('Medicine')
                            ->relationship(
                                name: 'userMedicine',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query->where('user_id', Auth::id()),
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->native(false)
                            ->columnSpanFull(),

                        // CA-18: current stock
                        TextInput::make('current_stock')
                            ->label('Current Stock')
                            ->numeric()
                            ->required()
                            ->default(0)
                            ->minValue(0)
                            ->suffix('units'),

                        // CA-19: configurable threshold
                        TextInput::make('low_stock_threshold')
                            ->label('Low Stock Alert Threshold')
                            ->numeric()
                            ->required()
                            ->default(5)
                            ->minValue(0)
                            ->helperText('You\'ll be alerted when stock falls to or below this number.')
                            ->suffix('units'),

                        Select::make('frequency')
                            ->label('Consumption Frequency')
                            ->required()
                            ->native(false)
                            ->default('daily')
                            ->options([
                                'hourly'   => 'Hourly',
                                'daily'    => 'Daily',
                                'weekly'   => 'Weekly',
                                '15_days'  => 'Every 15 Days',
                                'monthly'  => 'Monthly',
                            ])
                            ->helperText('Used to estimate days remaining.'),
                    ]),
            ]);
    }
}