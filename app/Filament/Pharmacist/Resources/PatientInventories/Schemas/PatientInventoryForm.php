<?php

namespace App\Filament\Pharmacist\Resources\PatientInventories\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Hidden;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PatientInventoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Patient Medicine Cabinet')
                    ->description('Set up medication metrics and safety limits for this patient.')
                    ->schema([
                        // 🚀 ULTIMATE FIX: Injects pharmacy_id right into the form's active lifecycle tracking matrix
                        Hidden::make('pharmacy_id')
                            ->default(fn () => Auth::user()->pharmacy_id)
                            ->required(),

                        Select::make('user_id')
                            ->label('Select Linked Patient')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->options(function () {
                                $pharmacyId = Auth::user()->pharmacy_id;

                                return User::whereHas('pharmacyUserLinks', function ($query) use ($pharmacyId) {
                                    $query->where('pharmacy_id', $pharmacyId);
                                })->pluck('name', 'id');
                            }),

                        Select::make('medicine_id')
                            ->label('Select Medication')
                            ->relationship('medicine', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Select::make('frequency')
                            ->label('Frequency')
                            ->options([
                                'hourly' => 'Hourly',
                                'daily' => 'Daily',
                                'weekly' => 'Weekly',
                                '15_days' => 'Every 15 Days',
                                'monthly' => 'Monthly',
                                'custom' => 'Custom',
                            ])
                            ->default('daily')
                            ->required()
                            ->helperText('How often does the patient take this medicine?'),

                        TextInput::make('current_stock')
                            ->label('Current On-Hand Quantity')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        TextInput::make('low_stock_threshold')
                            ->label('Low Stock Warning Threshold')
                            ->numeric()
                            ->default(5)
                            ->required(),
                    ])->columns(2)
            ]);
    }
}