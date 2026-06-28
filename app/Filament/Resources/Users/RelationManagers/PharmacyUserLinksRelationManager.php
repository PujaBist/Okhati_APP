<?php

namespace App\Filament\Resources\Users\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Providers relation manager.
 *
 * WHY THIS EXISTS:
 * The "full account context" user story needs an admin to see who is connected
 * to a user without leaving the user's page. A pharmacy is a "provider" — the
 * care/supply side of a patient's relationships. This panel surfaces the links
 * that already exist in the pharmacy_user_links table so the admin sees the
 * user AND their providers together.
 *
 * Read-only by design: the story is about VIEWING context, not editing
 * relationships.
 */
class PharmacyUserLinksRelationManager extends RelationManager
{
    protected static string $relationship = 'pharmacyUserLinks';

    protected static ?string $title = 'Providers (linked pharmacies)';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                // WHICH provider — the admin's first question.
                TextColumn::make('pharmacy.pharmacy_name')
                    ->label('Pharmacy')
                    ->searchable()
                    ->placeholder('—'),

                // Provider's operating status — flags a suspended/revoked
                // pharmacy a patient is still linked to.
                TextColumn::make('pharmacy.status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(?string $state): string => match ($state) {
                        'active' => 'success',
                        'suspended' => 'warning',
                        'revoked' => 'danger',
                        default => 'gray',
                    })
                    ->placeholder('—'),

                // WHEN the link formed — useful for investigating timelines.
                TextColumn::make('linked_at')
                    ->label('Linked on')
                    ->dateTime()
                    ->placeholder('—'),
            ]);
    }
}