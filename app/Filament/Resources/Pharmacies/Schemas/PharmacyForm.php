<?php

namespace App\Filament\Resources\Pharmacies\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PharmacyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('pharmacy_name')
                    ->required(),
                TextInput::make('owner_name')
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                Textarea::make('address')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('drug_license_number')
                    ->required(),
                TextInput::make('pharmacist_registration_number')
                    ->required(),
                TextInput::make('pan_vat_number')
                    ->required(),
                Select::make('pharmacy_type')
                    ->options(['retail' => 'Retail', 'wholesale' => 'Wholesale', 'hospital' => 'Hospital'])
                    ->default('retail')
                    ->required(),
                Textarea::make('documents_path')
                    ->default(null)
                    ->columnSpanFull(),
                Toggle::make('profile_completed')
                    ->required(),
                Toggle::make('is_approved')
                    ->required(),
                TextInput::make('approved_by')
                    ->numeric()
                    ->default(null),
                DateTimePicker::make('approved_at'),
                Textarea::make('rejection_reason')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->default(null),
            ]);
    }
}
