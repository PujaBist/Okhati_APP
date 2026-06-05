<?php

namespace App\Filament\Pharmacist\Resources\PatientInventories;

use App\Filament\Pharmacist\Resources\PatientInventories\Pages\CreatePatientInventory;
use App\Filament\Pharmacist\Resources\PatientInventories\Pages\EditPatientInventory;
use App\Filament\Pharmacist\Resources\PatientInventories\Pages\ListPatientInventories;
use App\Filament\Pharmacist\Resources\PatientInventories\Schemas\PatientInventoryForm;
use App\Filament\Pharmacist\Resources\PatientInventories\Tables\PatientInventoriesTable;
use App\Models\PatientInventory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PatientInventoryResource extends Resource
{
    protected static ?string $model = PatientInventory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return PatientInventoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PatientInventoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPatientInventories::route('/'),
            'create' => CreatePatientInventory::route('/create'),
            'edit' => EditPatientInventory::route('/{record}/edit'),
        ];
    }
}
