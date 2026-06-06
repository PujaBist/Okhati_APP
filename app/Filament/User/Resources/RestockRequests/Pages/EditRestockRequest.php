<?php

namespace App\Filament\User\Resources\RestockRequests\Pages;

use App\Filament\User\Resources\RestockRequests\RestockRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRestockRequest extends EditRecord
{
    protected static string $resource = RestockRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
