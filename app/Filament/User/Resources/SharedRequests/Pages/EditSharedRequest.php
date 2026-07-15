<?php

namespace App\Filament\User\Resources\SharedRequests\Pages;

use App\Filament\User\Resources\SharedRequests\SharedRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSharedRequest extends EditRecord
{
    protected static string $resource = SharedRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
