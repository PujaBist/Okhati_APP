<?php

namespace App\Filament\User\Resources\Dependents\Pages;

use App\Filament\User\Resources\Dependents\DependentResource;

use App\Filament\User\Widgets\MyGuardiansWidget;
use Filament\Resources\Pages\ListRecords;

class ListDependents extends ListRecords
{
    protected static string $resource = DependentResource::class;

    // CA-27: Show guardians section as a footer widget
    protected function getFooterWidgets(): array
    {
        return [
            MyGuardiansWidget::class,
        ];
    }
}