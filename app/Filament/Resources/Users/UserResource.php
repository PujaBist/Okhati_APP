<?php

namespace App\Filament\Resources\Users\Tables;

use App\Enums\AccountStatus;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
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
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->searchable(),

                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (AccountStatus $state) => $state->label())
                    ->color(fn (AccountStatus $state) => $state->color())
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),

                Action::make('ban')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (User $record) => ! $record->isBanned())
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
            ]);
    }
}