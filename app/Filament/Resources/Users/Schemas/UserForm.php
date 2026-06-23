<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->email()
                ->required()
                ->maxLength(255),

            TextInput::make('password')
                ->password()
                ->required(fn(string $context): bool => $context === 'create')
                ->dehydrated(fn($state) => filled($state))
                ->maxLength(255),


            Select::make('status')
                ->options([
                    'active' => 'Active',
                    'inactive' => 'Inactive',
                    'banned' => 'Banned',
                ])
                ->default('active')
                ->required(),

            DateTimePicker::make('banned_until')
                ->label('Banned Until')
                ->nullable(),

        
Select::make('role')
    ->label('Role')
    ->options([
        'admin' => 'Admin',
        'pharmacist' => 'Pharmacist',
        'user' => 'User',
    ])->required(),
    
        ]);
    }
}