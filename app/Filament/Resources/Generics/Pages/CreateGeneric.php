<?php

namespace App\Filament\Resources\Generics\Pages;

use App\Filament\Resources\Generics\GenericResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGeneric extends CreateRecord
{
    protected static string $resource = GenericResource::class;
}
