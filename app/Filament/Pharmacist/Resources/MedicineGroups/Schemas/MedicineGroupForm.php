<?php

namespace App\Filament\Pharmacist\Resources\MedicineGroups\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section; // Exactly correct namespace for Filament v4/v5!
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Illuminate\Support\Facades\Auth;

class MedicineGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Group Details')
                    ->description('Define the prescription or supply bundle details.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Group/Prescription Name')
                            ->placeholder('e.g., Post-Surgery Recovery Pack')
                            ->required()
                            ->maxLength(255),

                        Select::make('type')
                            ->options([
                                'prescription' => 'Doctor Prescription',
                                'bundle' => 'Pharma Bundle',
                            ])
                            ->required()
                            ->native(false),

                        Toggle::make('is_reusable')
                            ->label('Recurring Supply Bundle?')
                            ->helperText('Enable this if the bundle is a standard package for multiple users.')
                            ->default(false),

                        Hidden::make('provider_id')
                            ->default(fn () => Auth::id()),
                    ])->columns(2),

                Section::make('Medicines Included')
                    ->description('Add medicines to this group with specific dosage and schedules.')
                    ->schema([
                        Repeater::make('items')
                            ->relationship('items') 
                            ->schema([
                                Select::make('medicine_id')
                                    ->label('Medicine')
                                    ->relationship('medicine', 'name') 
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                TextInput::make('dosage')
                                    ->placeholder('e.g., 500mg or 2 tablets')
                                    ->required(),

                                TextInput::make('schedule')
                                    ->placeholder('e.g., 1-0-1 after food')
                                    ->required(),
                            ])
                            ->columns(3)
                            ->defaultItems(1)
                            ->addActionLabel('Add Another Medicine'),
                    ]),
            ]);
    }
}