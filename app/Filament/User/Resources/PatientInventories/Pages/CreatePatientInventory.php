<?php

namespace App\Filament\User\Resources\PatientInventories\Pages;

use App\Filament\User\Resources\PatientInventories\PatientInventoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePatientInventory extends CreateRecord
{
    protected static string $resource = PatientInventoryResource::class;
}
