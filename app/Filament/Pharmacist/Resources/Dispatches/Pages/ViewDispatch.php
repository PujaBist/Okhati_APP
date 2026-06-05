<?php

namespace App\Filament\Pharmacist\Resources\Dispatches\Pages;

use App\Filament\Pharmacist\Resources\Dispatches\DispatchResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\TextEntry;
use Filament\Schemas\Schema;

class ViewDispatch extends ViewRecord
{
    protected static string $resource = DispatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Dispatch Details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('dose.medicine.name')
                                    ->label('Medicine'),
                                
                                TextEntry::make('dose.frequency')
                                    ->label('Frequency')
                                    ->badge(),
                                
                                TextEntry::make('quantity')
                                    ->label('Quantity'),
                                
                                TextEntry::make('status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'pending' => 'gray',
                                        'verified' => 'success',
                                        'completed' => 'info',
                                        'cancelled' => 'danger',
                                        default => 'gray',
                                    }),
                                
                                TextEntry::make('dispatch_datetime')
                                    ->label('Dispatch Date & Time')
                                    ->dateTime('M d, Y h:i A'),
                                
                                TextEntry::make('otp_verified_at')
                                    ->label('OTP Verified At')
                                    ->dateTime('M d, Y h:i A')
                                    ->default('Not verified'),
                            ]),
                    ]),
                
                Section::make('Patient Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('user.name')
                                    ->label('Patient Name'),
                                
                                TextEntry::make('user.email')
                                    ->label('Patient Email'),
                                
                                TextEntry::make('user.phone')
                                    ->label('Patient Phone'),
                            ]),
                    ]),
                
                Section::make('Pharmacy Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('pharmacy.name')
                                    ->label('Pharmacy Name'),
                                
                                TextEntry::make('dispatchedBy.name')
                                    ->label('Dispatched By'),
                                
                                TextEntry::make('pharmacy.phone')
                                    ->label('Pharmacy Phone'),
                                
                                TextEntry::make('pharmacy.address')
                                    ->label('Pharmacy Address')
                                    ->columnSpanFull(),
                            ]),
                    ]),
                
                Section::make('Additional Information')
                    ->schema([
                        TextEntry::make('notes')
                            ->label('Notes')
                            ->default('No notes')
                            ->columnSpanFull(),
                        
                        TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime('M d, Y h:i A'),
                        
                        TextEntry::make('updated_at')
                            ->label('Last Updated')
                            ->dateTime('M d, Y h:i A'),
                    ]),
            ]);
    }
}
