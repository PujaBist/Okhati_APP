<?php

namespace App\Filament\Resources\Pharmacists\Pages;

use App\Filament\Resources\Pharmacists\PharmacistsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPharmacists extends EditRecord
{
    protected static string $resource = PharmacistsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
