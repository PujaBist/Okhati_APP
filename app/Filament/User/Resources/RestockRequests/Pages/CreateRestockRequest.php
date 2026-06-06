<?php

namespace App\Filament\User\Resources\RestockRequests\Pages;

use App\Filament\User\Resources\RestockRequests\RestockRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRestockRequest extends CreateRecord
{
    protected static string $resource = RestockRequestResource::class;
}
