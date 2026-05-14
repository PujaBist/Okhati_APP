<?php

namespace App\Filament\Resources\Pharmacistdetails\Pages;

use App\Filament\Resources\Pharmacistdetails\PharmacistdetailResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPharmacistdetail extends EditRecord
{
    protected static string $resource = PharmacistdetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
