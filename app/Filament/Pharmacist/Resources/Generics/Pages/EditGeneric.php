<?php

namespace App\Filament\Pharmacist\Resources\Generics\Pages;

use App\Filament\Pharmacist\Resources\Generics\GenericResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGeneric extends EditRecord
{
    protected static string $resource = GenericResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
