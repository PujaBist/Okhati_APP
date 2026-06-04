<?php

namespace App\Filament\Pharmacist\Resources\Users\Tables;

use Filament\Tables;
use Filament\Tables\Table;

class UsersTable
{public static function configure(Table $table): Table
{
    return $table
        ->query(
            fn () => \App\Models\User::when(
                auth()->check() && auth()->user()->hasRole('pharmacist') && auth()->user()->pharmacy_id,
                fn ($query) => $query->where('pharmacy_id', auth()->user()->pharmacy_id)
            )
        )
        ->searchable()
        ->paginated([10, 25, 50, 100])
        ->columns([
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable()
                ->label('Name'),
            
            Tables\Columns\TextColumn::make('phone')
                ->searchable()
                ->sortable()
                ->label('Phone'),
            
            Tables\Columns\TextColumn::make('email')
                ->searchable()
                ->label('Email'),
            
            Tables\Columns\TextColumn::make('pharmacy.id')
                ->label('Pharmacy')
                ->sortable(),
            
            Tables\Columns\BadgeColumn::make('roles.name')
                ->label('Role')
                ->colors([
                    'primary' => 'user',
                    'success' => 'pharmacy_staff',
                ]),
            
            Tables\Columns\TextColumn::make('created_at')
                ->label('Linked Date')
                ->dateTime('M d, Y')
                ->sortable(),
        ])
        ->filters([])
        ->actions([])
        ->bulkActions([]);
}
}