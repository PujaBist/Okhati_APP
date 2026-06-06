<?php

namespace App\Filament\Pharmacist\Resources\PatientInventories\Pages;

use App\Filament\Pharmacist\Resources\PatientInventories\PatientInventoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPatientInventory extends EditRecord
{
    protected static string $resource = PatientInventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}