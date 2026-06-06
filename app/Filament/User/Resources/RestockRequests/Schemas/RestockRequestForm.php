<?php

namespace App\Filament\User\Resources\RestockRequests\Schemas;

// THESE ARE THE CORRECT IMPORTS. DO NOT REMOVE THEM.
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Schemas\Schema;

class RestockRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            \Filament\Schemas\Components\Section::make('Request Details')
                ->schema([
                    Select::make('status')
                        ->label('Request Status')
                        ->options([
                            'pending'   => 'Pending',
                            'approved'  => 'Approved',
                            'rejected'  => 'Rejected',
                            'fulfilled' => 'Fulfilled',
                        ])
                        ->required(),
                ]),
        ]);
    }
}