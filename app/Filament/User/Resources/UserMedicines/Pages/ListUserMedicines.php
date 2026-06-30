<?php

namespace App\Filament\User\Resources\UserMedicines\Pages;

use App\Filament\User\Resources\UserMedicines\UserMedicineResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUserMedicines extends ListRecords
{
    protected static string $resource = UserMedicineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add Medicine'),
        ];
    }
}