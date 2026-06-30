<?php

namespace App\Filament\User\Resources\PatientInventories\Pages;

use App\Filament\User\Resources\PatientInventories\PatientInventoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePatientInventory extends CreateRecord
{
    protected static string $resource = PatientInventoryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        // Calculate initial alert status right after setup
        $this->record->updateAlertStatus();
    }
}