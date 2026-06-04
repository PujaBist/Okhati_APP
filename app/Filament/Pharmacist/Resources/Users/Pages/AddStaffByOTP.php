<?php

namespace App\Filament\Pharmacist\Resources\Users\Pages;

use App\Filament\Pharmacist\Resources\Users\UserResource;
use Filament\Resources\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;

class AddStaffByOTP extends Page
{
    protected static string $resource = UserResource::class;
    
    protected string $view = 'filament.pharmacist.resources.users.pages.add-staff-by-otp';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('phone')
                ->label('Employee Phone Number')
                ->tel()
                ->required(),
            Forms\Components\TextInput::make('otp_code')
                ->label('OTP')
                ->numeric()
                ->required()
                ->minValue(100000)
                ->maxValue(999999),
        ]);
    }

    public function linkUser(): void
    {
        $data = $this->form->getState();
        $pharmacyId = auth()->user()->pharmacy_id;
        $result = UserResource::linkUserByOTP($data['phone'], $data['otp_code'], $pharmacyId);

        if ($result['success']) {
            Notification::make()->title($result['message'])->success()->send();
            $this->form->fill();
        } else {
            Notification::make()->title($result['message'])->danger()->send();
        }
    }
}