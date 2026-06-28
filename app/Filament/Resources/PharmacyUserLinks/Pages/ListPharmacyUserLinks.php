<?php

namespace App\Filament\Resources\PharmacyUserLinks\Pages;

use App\Filament\Resources\PharmacyUserLinks\PharmacyUserLinkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPharmacyUserLinks extends ListRecords
{
    protected static string $resource = PharmacyUserLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
