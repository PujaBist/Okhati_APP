<?php

namespace App\Filament\User\Widgets;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;


class MyGuardiansWidget extends BaseWidget
{
    protected static ?string $heading = 'My Guardians';

    protected static ?string $description = 'People who can manage your medicines. Remove them at any time to revoke access immediately.';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                // CA-27: show all guardians linked to the current user
                User::query()
                    ->whereIn('id', auth()->user()->guardians()->pluck('users.id'))
            )
            ->columns([
                TextColumn::make('name')
                    ->weight('semibold')
                    ->searchable(),

                TextColumn::make('email')
                    ->color('gray'),

                TextColumn::make('phone')
                    ->placeholder('—'),
            ])
            ->recordActions([
                // CA-27: revoke guardian access immediately
                Action::make('remove')
                    ->label('Remove')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Remove Guardian')
                    ->modalDescription(fn (User $record) => "Remove {$record->name} as your guardian? They will lose access to your account immediately.")
                    ->action(function (User $record) {
                        auth()->user()->guardians()->detach($record->id);

                        Notification::make()
                            ->title('Guardian removed')
                            ->body("{$record->name} no longer has access to your account.")
                            ->success()
                            ->send();
                    }),
            ])
            ->emptyStateHeading('No guardians linked')
            ->emptyStateDescription('No one is currently managing your medicines.')
            ->emptyStateIcon('heroicon-o-shield-check');
    }
}