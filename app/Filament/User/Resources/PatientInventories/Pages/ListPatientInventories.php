<?php

namespace App\Filament\User\Resources\PatientInventories\Pages;

use App\Filament\User\Resources\PatientInventories\PatientInventoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPatientInventories extends ListRecords
{
    protected static string $resource = PatientInventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Set Up Inventory'),
        ];
    }
}