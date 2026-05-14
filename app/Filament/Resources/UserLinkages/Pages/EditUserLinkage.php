<?php

namespace App\Filament\Resources\UserLinkages\Pages;

use App\Filament\Resources\UserLinkages\UserLinkageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUserLinkage extends EditRecord
{
    protected static string $resource = UserLinkageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
