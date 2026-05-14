<?php

namespace App\Filament\Resources\Pharmacistdetails\Pages;

use App\Filament\Resources\Pharmacistdetails\PharmacistdetailResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPharmacistdetails extends ListRecords
{
    protected static string $resource = PharmacistdetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
