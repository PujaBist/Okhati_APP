<?php

namespace App\Filament\User\Resources\Dependents\Tables;

use App\Models\GuardianInvitation;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DependentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->heading('My Dependents')
            ->description('People whose medicines and inventory you manage.')

            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                TextColumn::make('email')
                    ->searchable()
                    ->color('gray'),

                TextColumn::make('phone')
                    ->placeholder('—'),

                TextColumn::make('userMedicines_count')
                    ->label('Medicines')
                    ->counts('userMedicines')
                    ->badge()
                    ->color('info'),
            ])

            ->filters([
                //
            ])

            ->headerActions([
                Action::make('generateOtp')
                    ->label('Generate OTP')
                    ->icon('heroicon-o-key')
                    ->color('primary')
                    ->action(function () {

                        $invitation = GuardianInvitation::generateFor(
                            auth()->id(),
                            'guardian'
                        );

                        Notification::make()
                            ->title('Your OTP: ' . $invitation->otp)
                            ->body('Share this with your guardian. Expires in 20 minutes.')
                            ->success()
                            ->persistent()
                            ->send();
                    }),

                Action::make('enterOtp')
                    ->label('Link via OTP')
                    ->icon('heroicon-o-link')
                    ->color('gray')

                    ->form([
                        TextInput::make('otp')
                            ->label('Enter OTP Code')
                            ->placeholder('000000')
                            ->required()
                            ->minLength(6)
                            ->maxLength(6)
                            ->helperText(
                                'Ask the patient to generate an OTP and share it with you.'
                            ),
                    ])

                    ->action(function (array $data) {

                        $invitation = GuardianInvitation::where('otp', $data['otp'])
                            ->where('type', 'guardian')
                            ->where('status', 'pending')
                            ->where('expires_at', '>', now())
                            ->first();

                        if (! $invitation) {

                            Notification::make()
                                ->title('Invalid or expired OTP')
                                ->body('Ask the patient to generate a new code.')
                                ->danger()
                                ->send();

                            return;
                        }

                        if ($invitation->dependent_id === auth()->id()) {

                            Notification::make()
                                ->title('Invalid OTP')
                                ->body('You cannot link to yourself.')
                                ->danger()
                                ->send();

                            return;
                        }

                        $invitation->accept(auth()->id());

                        Notification::make()
                            ->title('Linked successfully')
                            ->body(
                                "You are now a guardian for {$invitation->dependent->name}."
                            )
                            ->success()
                            ->send();
                    }),
            ])

            ->recordActions([
                Action::make('viewMedicines')
                    ->label('Medicines')
                    ->icon('heroicon-o-beaker')
                    ->color('info')

                    ->infolist([
                        RepeatableEntry::make('userMedicines')
                            ->label('')

                            ->schema([
                                ImageEntry::make('photo')
                                    ->label('')
                                    ->disk('public')
                                    ->circular()
                                    ->defaultImageUrl(null),

                                TextEntry::make('name')
                                    ->weight('bold'),

                                TextEntry::make('dosage')
                                    ->placeholder('—'),

                                TextEntry::make('frequency_label')
                                    ->label('Frequency')
                                    ->badge()
                                    ->color('info'),

                                TextEntry::make('status')
                                    ->badge()
                                    ->color(
                                        fn (string $state) => match ($state) {
                                            'active' => 'success',
                                            'paused' => 'warning',
                                            'completed' => 'gray',
                                            default => 'gray',
                                        }
                                    ),

                                TextEntry::make('start_date')
                                    ->date('d M Y'),

                                TextEntry::make('end_date')
                                    ->date('d M Y')
                                    ->placeholder('Ongoing'),
                            ])

                            ->columns(3),
                    ])

                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),
                                    Action::make('viewInventory')
                    ->label('Inventory')
                    ->icon('heroicon-o-archive-box')
                    ->color('warning')

                    ->infolist([
                        RepeatableEntry::make('patientInventories')
                            ->label('')

                            ->schema([
                                TextEntry::make('userMedicine.name')
                                    ->label('Medicine')
                                    ->weight('bold'),

                                TextEntry::make('current_stock')
                                    ->label('Stock')
                                    ->suffix(' units'),

                                TextEntry::make('low_stock_threshold')
                                    ->label('Threshold')
                                    ->suffix(' units'),

                                TextEntry::make('days_remaining')
                                    ->label('Days Left')
                                    ->placeholder('—'),

                                TextEntry::make('alert_status')
                                    ->label('Status')
                                    ->badge()
                                    ->color(
                                        fn (string $state) => match ($state) {
                                            'critical' => 'danger',
                                            'low' => 'warning',
                                            default => 'success',
                                        }
                                    ),
                            ])

                            ->columns(2),
                    ])

                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),

                Action::make('markTaken')
                    ->label('Mark Taken')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')

                    ->form([
                        Select::make('user_medicine_id')
                            ->label('Select Medicine')
                            ->options(
                                fn (User $record) => $record
                                    ->userMedicines()
                                    ->where('status', 'active')
                                    ->pluck('name', 'id')
                            )
                            ->required()
                            ->native(false),
                    ])

                    ->action(function (User $record, array $data) {

                        $medicine = $record
                            ->userMedicines()
                            ->find($data['user_medicine_id']);

                        if (! $medicine) {
                            return;
                        }

                        $medicine->logs()->create([
                            'user_id' => $record->id,
                            'status' => 'taken',
                            'logged_at' => now(),
                            'scheduled_at' => now(),
                            'logged_by' => auth()->id(),
                            'logged_by_role' => 'guardian',
                        ]);

                        Notification::make()
                            ->title('Marked as taken')
                            ->body(
                                "{$medicine->name} marked as taken for {$record->name}."
                            )
                            ->success()
                            ->send();
                    }),

                DeleteAction::make('unlink')
                    ->label('Remove')
                    ->modalHeading('Remove Dependent')
                    ->modalDescription(
                        fn (User $record) =>
                            "Remove {$record->name} from your dependents? You will lose access immediately."
                    )
                    ->using(
                        fn (User $record) =>
                            auth()->user()->dependents()->detach($record->id)
                    )
                    ->successNotificationTitle('Dependent removed'),
            ])

            ->toolbarActions([
                //
            ])

            ->emptyStateHeading('No dependents linked')

            ->emptyStateDescription(
                'Generate an OTP and share it with someone, or enter an OTP to link as a guardian.'
            )

            ->emptyStateIcon('heroicon-o-users');
    }
}