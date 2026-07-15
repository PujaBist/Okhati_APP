<?php

namespace App\Filament\User\Resources\Dependents\Pages;

use App\Filament\User\Resources\Dependents\DependentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDependent extends CreateRecord
{
    protected static string $resource = DependentResource::class;
}
