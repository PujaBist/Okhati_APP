<?php

namespace App\Filament\Pharmacist\Resources\Generics\Pages;

use App\Filament\Pharmacist\Resources\Generics\GenericResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGenerics extends ListRecords
{
    protected static string $resource = GenericResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
