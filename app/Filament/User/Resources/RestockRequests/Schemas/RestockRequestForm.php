<?php

namespace App\Filament\User\Resources\RestockRequests\Schemas;

use Filament\Forms\Components\Select;

use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use App\Models\RestockRequest;
use Filament\Notifications\Notification;

class RestockRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Request Management')
                ->schema([
                    // Show status as disabled so the patient knows the current state
                    Select::make('status')
                        ->label('Current Request Status')
                        ->options([
                            'pending'   => 'Pending',
                            'accepted'  => 'Accepted',
                            'fulfilled' => 'Fulfilled',
                        ])
                        ->disabled(),

                    // Action for the patient to accept the request
                    Placeholder::make('accept_action')
                        ->label('Authorization')
                        ->content(fn ($record) => $record->status === 'pending' 
                            ? 'Click below to accept this restock.' 
                            : 'Request already accepted.')
                        ->extraAttributes(['class' => 'font-bold']),

                    // Corrected Actions component structure
                    Actions::make([
                        \Filament\Actions\Action::make('accept')
                            ->label('Accept Request')
                            ->color('success')
                            ->icon('heroicon-o-check')
                            ->visible(fn ($record) => $record->status === 'pending')
                            ->action(function ($record) {
                                // 1. Generate a 6-digit OTP
                                $otp = rand(100000, 999999);

                                // 2. Update status and save OTP
                                $record->update([
                                    'status' => 'accepted',
                                    'otp_code' => $otp,
                                ]);

                                // 3. Notify the user
                                Notification::make()
                                    ->success()
                                    ->title('Request Accepted')
                                    ->body("Request accepted. Your OTP is {$otp}. Provide this to your pharmacist.")
                                    ->send();
                            }),
                    ]),
                ]),
        ]);
    }
}