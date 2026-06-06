<?php

namespace App\Filament\Pharmacist\Resources\PatientInventories\Pages;

use App\Filament\Pharmacist\Resources\PatientInventories\PatientInventoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePatientInventory extends CreateRecord
{
    protected static string $resource = PatientInventoryResource::class;


    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}