<?php

namespace App\Filament\User\Resources\SharedRequests;

use App\Filament\User\Resources\SharedRequests\Pages\ListSharedRequests;
use App\Models\SharedMedicineRequest;
use App\Models\UserMedicine;
use BackedEnum;
use Filament\Actions\Action;
use UnitEnum;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SharedRequestResource extends Resource
{
protected static ?string $model = SharedMedicineRequest::class;

protected static BackedEnum|string|null $navigationIcon = null;

protected static UnitEnum|string|null $navigationGroup = 'My Network';

protected static ?string $navigationLabel = 'Shared Medicines';

protected static ?string $modelLabel = 'Shared Request';

protected static ?string $slug = 'shared-requests';
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id())
            ->with(['pharmacy', 'sharedBy', 'shareable']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->heading('Shared Medicines & Prescriptions')
            ->description('Review medicines shared by your pharmacy or doctor.')
            ->columns([
                TextColumn::make('pharmacy.pharmacy_name')
                    ->label('From')
                    ->searchable()
                    ->weight('semibold'),

                TextColumn::make('shareable_name')
                    ->label('Medicine / Group')
                    ->searchable(),

                TextColumn::make('shareable_type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => $state === 'group' ? 'Prescription' : 'Single Medicine')
                    ->color(fn (string $state) => $state === 'group' ? 'info' : 'gray'),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'accepted' => 'success',
                        'rejected' => 'danger',
                        default    => 'warning',
                    }),

                TextColumn::make('shared_at')
                    ->label('Shared')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending'  => 'Pending',
                        'accepted' => 'Accepted',
                        'rejected' => 'Rejected',
                    ]),

                SelectFilter::make('shareable_type')
                    ->label('Type')
                    ->options([
                        'medicine' => 'Single Medicine',
                        'group'    => 'Prescription',
                    ]),
            ])
            ->recordActions([
                // CA-28: View details
                Action::make('viewDetails')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->infolist(function (SharedMedicineRequest $record): array {
                        if ($record->shareable_type === 'group') {
                            return [
                                RepeatableEntry::make('shareable.items')
                                    ->label('Medicines in this prescription')
                                    ->schema([
                                        TextEntry::make('medicine.name')
                                            ->label('Medicine')
                                            ->weight('bold'),
                                        TextEntry::make('dosage')->label('Dosage'),
                                        TextEntry::make('schedule')->label('Schedule'),
                                    ])
                                    ->columns(3),
                            ];
                        }

                        return [
                            TextEntry::make('shareable.name')->label('Medicine'),
                            TextEntry::make('shareable.generic_name')
                                ->label('Generic Name')
                                ->placeholder('—'),
                            TextEntry::make('patient_message')
                                ->label('Note from pharmacy')
                                ->placeholder('No note provided'),
                        ];
                    })
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),

                // CA-28: Accept
                Action::make('accept')
                    ->label('Accept')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (SharedMedicineRequest $record) => $record->isPending())
                    ->requiresConfirmation()
                    ->modalHeading('Accept this prescription?')
                    ->modalDescription('The medicines will be added to your medicine list.')
                    ->action(function (SharedMedicineRequest $record) {
                        $record->accept();

                        if ($record->shareable_type === 'medicine') {
                            $med = $record->shareable;
                            UserMedicine::firstOrCreate(
                                ['user_id' => auth()->id(), 'medicine_id' => $med->id],
                                [
                                    'name'            => $med->name,
                                    'dosage'          => $record->patient_message,
                                    'frequency_count' => 1,
                                    'frequency_unit'  => 'daily',
                                    'start_date'      => now(),
                                    'status'          => 'active',
                                ]
                            );
                        } elseif ($record->shareable_type === 'group') {
                            foreach ($record->shareable->items as $item) {
                                UserMedicine::firstOrCreate(
                                    ['user_id' => auth()->id(), 'medicine_id' => $item->medicine_id],
                                    [
                                        'name'            => $item->medicine->name,
                                        'dosage'          => $item->dosage,
                                        'frequency_count' => 1,
                                        'frequency_unit'  => 'daily',
                                        'start_date'      => now(),
                                        'status'          => 'active',
                                    ]
                                );
                            }
                        }

                        Notification::make()
                            ->title('Prescription accepted')
                            ->body('Medicines have been added to your list.')
                            ->success()
                            ->send();
                    }),

                // CA-28: Reject
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (SharedMedicineRequest $record) => $record->isPending())
                    ->form([
                        Textarea::make('patient_message')
                            ->label('Reason for rejection (optional)')
                            ->maxLength(500),
                    ])
                    ->action(function (SharedMedicineRequest $record, array $data) {
                        $record->reject($data['patient_message'] ?? null);

                        Notification::make()
                            ->title('Prescription rejected')
                            ->body('The pharmacy has been notified.')
                            ->warning()
                            ->send();
                    }),
            ])
            ->defaultSort('shared_at', 'desc')
            ->emptyStateHeading('No shared medicines')
            ->emptyStateDescription('When a pharmacy shares medicines with you, they will appear here.')
            ->emptyStateIcon('heroicon-o-inbox');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSharedRequests::route('/'),
        ];
    }
}