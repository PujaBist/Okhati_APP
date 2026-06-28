<?php

namespace App\Filament\Resources\PharmacyUserLinks\Pages;

use App\Filament\Resources\PharmacyUserLinks\PharmacyUserLinkResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPharmacyUserLink extends EditRecord
{
    protected static string $resource = PharmacyUserLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
