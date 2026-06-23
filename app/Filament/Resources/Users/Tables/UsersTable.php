<?php

namespace App\Filament\Resources\Users\Tables;

use App\Enums\AccountStatus;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
         ->recordUrl(fn ($record) => \App\Filament\Resources\Users\UserResource::getUrl('view', ['record' => $record]))
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->searchable(),
                //TextColumn::make('password')->hashed(),
                //TextColumn::make('status')->badge(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn(AccountStatus $state) => $state->label())
                    ->color(fn(AccountStatus $state) => $state->color()),

                TextColumn::make('banned_until')
                    ->dateTime()
                    ->placeholder('N/A'),
                TextColumn::make('roles.name')
                    ->badge(),

            ])

            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),

                Action::make('deactivate')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->visible(fn(User $record) => $record->isActive())
                    ->schema([
                        Textarea::make('reason')->required()->maxLength(1000),
                    ])
                    ->action(function (User $record, array $data) {
                        $record->deactivate($data['reason'], auth()->id());
                        Notification::make()->title('Account deactivated')->warning()->send();
                    }),

                Action::make('ban')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn(User $record) => !$record->isBanned())
                    ->schema([
                        Textarea::make('reason')->required()->maxLength(1000),
                        DateTimePicker::make('banned_until')
                            ->helperText('Leave empty for a permanent ban.')
                            ->minDate(now()),
                    ])
                    ->action(function (User $record, array $data) {
                        $until = filled($data['banned_until'] ?? null)
                            ? Carbon::parse($data['banned_until'])
                            : null;

                        $record->ban($data['reason'], auth()->id(), $until);

                        Notification::make()->title('Account banned')->danger()->send();
                    }),

                Action::make('reactivate')
                    ->label('Reactivate')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn(User $record) => !$record->isActive())
                    ->schema([
                        Textarea::make('reason')->maxLength(1000),
                    ])
                    ->action(function (User $record, array $data) {
                        $record->reactivate($data['reason'] ?? null, auth()->id());
                        Notification::make()->title('Account reactivated')->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
      
                ]),
            ]);
    }
}