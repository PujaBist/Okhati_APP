<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EditProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.edit-profile';

    protected static bool $shouldRegisterNavigation = false;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(
            Auth::user()->only(['name', 'phone', 'age', 'avatar'])
        );
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('avatar')
                    ->label('Profile Photo')
                    ->image()
                    ->avatar()
                    ->imageEditor()
                    ->circleCropper()
                    ->disk('public')
                    ->directory('avatars')
                    ->maxSize(2048)
                    ->columnSpanFull(),

                TextInput::make('name')
                    ->label('Full Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('phone')
                    ->label('Phone Number')
                    ->tel()
                    ->unique(table: 'users', column: 'phone', ignorable: Auth::user())
                    ->maxLength(20),

                TextInput::make('age')
                    ->label('Age')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100)
                    ->suffix('yrs'),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        /** @var User $user */
        $user = Auth::user();

        if (
            isset($data['avatar'])
            && $data['avatar'] !== $user->avatar
            && $user->avatar
        ) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->fill($data);

        if (!$user->profile_completed_at && filled($user->name) && filled($user->age)) {
            $user->profile_completed_at = now();
        }

        $user->save();

        Notification::make()
            ->title('Profile updated')
            ->success()
            ->send();
    }
}