<?php

namespace App\Filament\Pharmacist\Resources\Medicines\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MedicineForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('generic_name')
                    ->default(null),
                TextInput::make('classification')
                    ->default(null),
                TextInput::make('manufacturer')
                    ->default(null),
                TextInput::make('price')
                    ->numeric()
                    ->default(null)
                    ->prefix('$'),
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->default(0),
                DatePicker::make('expiry_date'),
                TextInput::make('batch_no')
                    ->default(null),
            ]);
    }
}
