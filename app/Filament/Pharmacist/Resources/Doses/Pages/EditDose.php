<?php

namespace App\Filament\Pharmacist\Resources\Doses\Pages;

use App\Filament\Pharmacist\Resources\Doses\DoseResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDose extends EditRecord
{
    protected static string $resource = DoseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
