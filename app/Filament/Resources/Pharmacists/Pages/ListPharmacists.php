<?php

namespace App\Filament\Resources\Pharmacists\Pages;

use App\Filament\Resources\Pharmacists\PharmacistsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPharmacists extends ListRecords
{
    protected static string $resource = PharmacistsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
