<?php

namespace App\Filament\User\Resources\UserMedicines\Pages;

use App\Filament\User\Resources\UserMedicines\UserMedicineResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUserMedicine extends CreateRecord
{
    protected static string $resource = UserMedicineResource::class;
}
