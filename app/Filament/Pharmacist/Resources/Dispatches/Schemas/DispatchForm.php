<?php

namespace App\Filament\Pharmacist\Resources\Dispatches\Schemas;

use App\Models\Dose;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class DispatchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Dispatch Information')
                    ->schema([
                        Select::make('dose_id')
                            ->label('Dose (Medicine)')
                            ->relationship('dose', 'id')
                            ->getOptionLabelFromRecordUsing(fn (Dose $record) => 
                                $record->medicine 
                                    ? "{$record->medicine->name} - {$record->frequency}" 
                                    : "Dose #{$record->id}"
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('Select the dose prescription for this dispatch'),
                        
                        // 🔒 SECURE PATIENT DROPDOWN (FIXED MECHANISM)
                        Select::make('user_id')
                            ->label('Patient/User')
                            ->relationship(
                                name: 'user', 
                                titleAttribute: 'name',
                                // 🔥 Injects the exact pivot relationship check from your patient cabinet logic
                                modifyQueryUsing: function (Builder $query) {
                                    $pharmacyId = auth()->user()->corporate_profile_id ?? auth()->user()->pharmacy_id;
                                    
                                    return $query->whereHas('pharmacyUserLinks', function ($q) use ($pharmacyId) {
                                        $q->where('pharmacy_id', $pharmacyId);
                                    });
                                }
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('Select the patient who will receive this dispatch'),
                        
                        TextInput::make('quantity')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->helperText('Number of units to dispatch'),
                        
                        DateTimePicker::make('dispatch_datetime')
                            ->label('Dispatch Date & Time')
                            ->default(now())
                            ->required(),
                        
                        Textarea::make('notes')
                            ->label('Notes')
                            ->rows(3)
                            ->placeholder('Add any additional notes about this dispatch'),
                    ]),
                
                Section::make('OTP Verification')
                    ->schema([
                        TextInput::make('otp')
                            ->label('Enter OTP')
                            ->length(6)
                            ->required()
                            ->helperText('Enter the 6-digit OTP provided by the patient')
                            ->placeholder('000000')
                            ->visible(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord),
                    ])
                    ->description('The patient must provide the OTP to authorize this dispatch'),
                
                // Hidden fields for logging
                Hidden::make('dispatched_by')
                    ->default(fn () => auth()->id()),
                
                Hidden::make('pharmacy_id')
                    ->default(fn () => auth()->user()->corporate_profile_id ?? auth()->user()->pharmacy_id),
            ]);
    }
}