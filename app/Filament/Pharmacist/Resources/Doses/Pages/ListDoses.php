<?php

namespace App\Filament\Pharmacist\Resources\Doses\Pages;

use App\Filament\Pharmacist\Resources\Doses\DoseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDoses extends ListRecords
{
    protected static string $resource = DoseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
