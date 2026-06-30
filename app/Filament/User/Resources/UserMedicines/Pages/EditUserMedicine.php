<?php

namespace App\Filament\User\Resources\UserMedicines\Pages;

use App\Filament\User\Resources\UserMedicines\UserMedicineResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUserMedicine extends EditRecord
{
    protected static string $resource = UserMedicineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
    protected function mutateFormDataBeforeSave(array $data): array
    {
        \Illuminate\Support\Facades\Log::info('SAVE DATA:', $data);
 
        return $data;
    }
}