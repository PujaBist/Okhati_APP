<?php

namespace App\Filament\User\Resources\UserMedicines\Pages;

use App\Filament\User\Resources\UserMedicines\UserMedicineResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUserMedicine extends CreateRecord
{
    protected static string $resource = UserMedicineResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }
}