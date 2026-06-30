<?php

namespace App\Filament\User\Resources\PatientInventories\Pages;

use App\Filament\User\Resources\PatientInventories\PatientInventoryResource;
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
}
