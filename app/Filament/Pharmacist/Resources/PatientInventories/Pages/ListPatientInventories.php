<?php

namespace App\Filament\Pharmacist\Resources\PatientInventories\Pages;

use App\Filament\Pharmacist\Resources\PatientInventories\PatientInventoryResource;
use App\Filament\Pharmacist\Widgets\RestockStatusWidget;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListPatientInventories extends ListRecords
{
    protected static string $resource = PatientInventoryResource::class;

    /**
     * 🚀 This places the Create Button at the top right of the page cleanly
     */
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    /**
     * Scopes the list query to the pharmacist's active pharmacy location
     */
    protected function getTableQuery(): ?Builder
    {
        $query = parent::getTableQuery();
        $pharmacyId = Auth::user()->pharmacy_id;
        

        if (!$pharmacyId) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('pharmacy_id', $pharmacyId);
    }


    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getFooterWidgets(): array
{
    return [
        RestockStatusWidget::class,
    ];
}
}