<?php

namespace App\Filament\User\Widgets;

use App\Models\PharmacyUserLink;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class LinkedProvidersWidget extends BaseWidget
{
    protected static ?string $heading = 'My Linked Pharmacies';

    protected static ?string $description = 'Pharmacies connected to your account. Unlink to stop them from sharing medicines with you.';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                PharmacyUserLink::query()
                    ->where('user_id', auth()->id())
                    ->with('pharmacy')
            )
            ->columns([
                TextColumn::make('pharmacy.pharmacy_name')
                    ->label('Pharmacy')
                    ->weight('semibold')
                    ->searchable(),

                TextColumn::make('pharmacy.address')
                    ->label('Address')
                    ->placeholder('—'),

                TextColumn::make('linked_at')
                    ->label('Linked Since')
                    ->date('d M Y'),
            ])
            ->recordActions([
                // CA-30: unlink provider
                Action::make('unlink')
                    ->label('Unlink')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Unlink Pharmacy')
                    ->modalDescription(fn (PharmacyUserLink $record) => "Unlink {$record->pharmacy?->name}? They will no longer be able to share medicines with you.")
                    ->action(function (PharmacyUserLink $record) {
                        $name = $record->pharmacy?->name;
                        $record->delete();

                        Notification::make()
                            ->title('Pharmacy unlinked')
                            ->body("{$name} has been removed from your account.")
                            ->success()
                            ->send();
                    }),
            ])
            ->emptyStateHeading('No pharmacies linked')
            ->emptyStateDescription('You are not linked to any pharmacy yet.')
            ->emptyStateIcon('heroicon-o-building-storefront');
    }
}