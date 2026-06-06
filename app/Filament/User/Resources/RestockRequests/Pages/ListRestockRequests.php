<?php

namespace App\Filament\User\Resources\RestockRequests\Pages;

use App\Filament\User\Resources\RestockRequests\RestockRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRestockRequests extends ListRecords
{
    protected static string $resource = RestockRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
