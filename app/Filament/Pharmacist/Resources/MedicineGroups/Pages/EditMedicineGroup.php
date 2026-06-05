<?php

namespace App\Filament\Pharmacist\Resources\MedicineGroups\Pages;

use App\Filament\Pharmacist\Resources\MedicineGroups\MedicineGroupResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMedicineGroup extends EditRecord
{
    protected static string $resource = MedicineGroupResource::class;
 protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}