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
    protected function resolveRecord($key): \Illuminate\Database\Eloquent\Model
{
    // This tells Filament: "When I get a user_id, find the inventory belonging to that user"
    return \App\Models\PatientInventory::where('user_id', $key)->firstOrFail();
}

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}