<?php

namespace App\Filament\Pharmacist\Resources\MedicineGroups\Pages;

use App\Filament\Pharmacist\Resources\MedicineGroups\MedicineGroupResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMedicineGroup extends CreateRecord
{
    protected static string $resource = MedicineGroupResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}