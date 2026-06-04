<?php

namespace App\Filament\Pharmacist\Resources\Doses\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DoseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('medicine_id')
                    ->required()
                    ->numeric(),
                Select::make('frequency')
                    ->options([
            'hourly' => 'Hourly',
            'daily' => 'Daily',
            'weekly' => 'Weekly',
            '15_days' => '15 days',
            'monthly' => 'Monthly',
            'custom' => 'Custom',
        ])
                    ->required(),
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('reminder')
                    ->required(),
                DateTimePicker::make('start_datetime')
                    ->required(),
                Toggle::make('strict_mode')
                    ->required(),
            ]);
    }
}
