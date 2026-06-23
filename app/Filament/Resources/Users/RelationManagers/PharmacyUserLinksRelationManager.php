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
 * relationships. Re-wiring which pharmacy serves a patient is a risky action
 * that shouldn't be one click away on a context screen.
 */
class PharmacyUserLinksRelationManager extends RelationManager
{
    // Reads the User::pharmacyUserLinks() relationship — that's the reverse
    // lookup ("this user's links") the panel iterates over.
    protected static string $relationship = 'pharmacyUserLinks';

    protected static ?string $title = 'Providers (linked pharmacies)';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                // WHICH provider — the admin's first question.
                TextColumn::make('pharmacy.name')
                    ->label('Pharmacy')
                    ->searchable(),

                // Verification matters in healthcare: an unverified provider
                // linked to a patient is a flag worth seeing at a glance.
                TextColumn::make('pharmacy.verification_status')
                    ->label('Status')
                    ->badge()
                    ->placeholder('—'),

                // WHEN the link formed — useful for investigating timelines.
                TextColumn::make('linked_at')
                    ->label('Linked on')
                    ->dateTime()
                    ->placeholder('—'),
            ]);
    }
}