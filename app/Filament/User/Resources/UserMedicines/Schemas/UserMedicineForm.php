<?php

namespace App\Filament\User\Resources\UserMedicines\Schemas;

use App\Models\Medicine;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserMedicineForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Medicine')
                    ->columns(2)
                    ->components([
                        Select::make('medicine_id')
                            ->label('Select from catalog (optional)')
                            ->relationship('catalogMedicine', 'name')
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->helperText('If your medicine isn\'t listed, leave this empty and type the name below.')
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $medicine = Medicine::find($state);
                                    if ($medicine) {
                                        $set('name', $medicine->name);
                                    }
                                }
                            })
                            ->columnSpanFull(),

                        TextInput::make('name')
                            ->label('Medicine Name')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Auto-filled if selected above, or type your own.')
                            ->columnSpanFull(),

                        TextInput::make('dosage')
                            ->label('Dosage')
                            ->placeholder('e.g. 500mg, 2 tablets')
                            ->maxLength(100),

                        // CA-05: photo
                        FileUpload::make('photo')
                            ->label('Medicine Photo')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/jfif', '.jfif'])
                            ->imageEditor()
                            ->disk('public')
                            ->directory('user-medicines')
                            ->maxSize(2048)
                            ->columnSpanFull(),
                    ]),

                Section::make('Frequency')
                    ->description('How often should this medicine be taken?')
                    ->columns(2)
                    ->components([
                        TextInput::make('frequency_count')
                            ->label('Times')
                            ->numeric()
                            ->required()
                            ->default(1)
                            ->minValue(1)
                            ->maxValue(24),

                        Select::make('frequency_unit')
                            ->label('Per')
                            ->required()
                            ->native(false)
                            ->default('daily')
                            ->options([
                                'daily' => 'Day',
                                'weekly' => 'Week',
                                'monthly' => 'Month',
                            ]),
                    ]),

                Section::make('Schedule & Status')
                    ->columns(3)
                    ->components([
                        DatePicker::make('start_date')
                            ->label('Start Date')
                            ->required()
                            ->native(false)
                            ->default(now())
                            ->displayFormat('d M Y'),

                        DatePicker::make('end_date')
                            ->label('End Date')
                            ->helperText('Leave empty if ongoing')
                            ->native(false)
                            ->displayFormat('d M Y')
                            ->afterOrEqual('start_date'),

                        Select::make('status')
                            ->required()
                            ->native(false)
                            ->default('active')
                            ->options([
                                'active' => 'Active',
                                'paused' => 'Paused',
                                'completed' => 'Completed',
                            ]),
                    ]),

                // CA-10: reminder times inline — no separate resource needed
                Section::make('Reminders')
                    ->description('Set one or more times to be reminded to take this medicine.')
                    ->components([
                        Repeater::make('reminders')
                            ->relationship('reminders')
                            ->schema([
                                // CA-10: custom time per reminder
                                TimePicker::make('remind_at')
                                    ->label('Reminder Time')
                                    ->required()
                                    ->seconds(false),

                                // CA-14: configurable snooze
                                Select::make('snooze_duration')
                                    ->label('Snooze Duration')
                                    ->options([
                                        5 => '5 minutes',
                                        10 => '10 minutes',
                                        15 => '15 minutes',
                                    ])
                                    ->default(10)
                                    ->native(false)
                                    ->required(),

                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true)
                                    ->inline(false),
                            ])
                            ->columns(3)
                            ->addActionLabel('+ Add Reminder Time')
                            ->defaultItems(0)
                            ->reorderable(false)
                            ->mutateRelationshipDataBeforeCreateUsing(function (array $data): array {
                                $data['user_id'] = auth()->id();
                                return $data;
                            })
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}