<?php

namespace App\Filament\Pharmacist\Resources\Users\Pages;

use App\Filament\Pharmacist\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
}
