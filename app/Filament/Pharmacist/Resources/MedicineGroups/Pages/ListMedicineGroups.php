<?php

namespace App\Filament\Pharmacist\Resources\MedicineGroups\Pages;

use App\Filament\Pharmacist\Resources\MedicineGroups\MedicineGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMedicineGroups extends ListRecords
{
    protected static string $resource = MedicineGroupResource::class;
 protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}