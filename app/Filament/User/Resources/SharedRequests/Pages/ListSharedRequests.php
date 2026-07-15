<?php

namespace App\Filament\User\Resources\SharedRequests\Pages;

use App\Filament\User\Resources\SharedRequests\SharedRequestResource;
use App\Filament\User\Widgets\LinkedProvidersWidget;
use Filament\Resources\Pages\ListRecords;

class ListSharedRequests extends ListRecords
{
    protected static string $resource = SharedRequestResource::class;

    // CA-30: show linked providers below the shared requests table
    protected function getFooterWidgets(): array
    {
        return [
            LinkedProvidersWidget::class,
        ];
    }
}