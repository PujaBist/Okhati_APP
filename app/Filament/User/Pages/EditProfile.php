<?php

namespace App\Filament\User\Pages;

use Filament\Pages\Page;
use Filament\Forms\Form;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;

class EditProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-circle';
    protected static ?string $title = 'My Profile';
    protected string $view = 'filament.user.pages.edit-profile'; // ✅ no static
    protected static bool $shouldRegisterNavigation = true;

    public ?array $data = [];

    public function mount(): void
    {
        $this->data = [
            'name'  => auth()->user()->name,
            'age'   => auth()->user()->profile?->age,
            'photo' => auth()->user()->profile?->photo,
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('My Profile')
                    ->schema([
                        FileUpload::make('photo')
                            ->label('Profile Photo')
                            ->image()
                            ->avatar()
                            ->directory('profile-photos')
                            ->visibility('public'),

                        TextInput::make('name')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('age')
                            ->label('Age')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(120),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        auth()->user()->update([
            'name' => $data['name'],
        ]);

        auth()->user()->profile()->updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'age'   => $data['age'],
                'photo' => $data['photo'],
            ]
        );

        Notification::make()
            ->title('Profile saved!')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Profile')
                ->action('save'),
        ];
    }
}