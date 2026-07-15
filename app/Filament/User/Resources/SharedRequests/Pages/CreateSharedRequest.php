<?php

namespace App\Filament\User\Resources\SharedRequests\Pages;

use App\Filament\User\Resources\SharedRequests\SharedRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSharedRequest extends CreateRecord
{
    protected static string $resource = SharedRequestResource::class;
}
