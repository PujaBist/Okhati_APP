<?php

namespace App\Filament\Resources\UserLinkages\Pages;

use App\Filament\Resources\UserLinkages\UserLinkageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUserLinkages extends ListRecords
{
    protected static string $resource = UserLinkageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
