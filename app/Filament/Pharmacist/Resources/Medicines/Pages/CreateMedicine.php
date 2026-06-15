<?php

namespace App\Filament\Pharmacist\Resources\Medicines\Pages;

use App\Filament\Pharmacist\Resources\Medicines\MedicineResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMedicine extends CreateRecord
{
    protected static string $resource = MedicineResource::class;
    // Inside App\Filament\Pharmacist\Resources\Medicines\Pages\CreateMedicine.php
protected function mutateFormDataBeforeCreate(array $data): array
{
    $data['status'] = 'pending';
    return $data;
}
}