<?php

namespace App\Filament\Pharmacist\Resources\MedicineGroups;

use App\Filament\Pharmacist\Resources\MedicineGroups\Pages\CreateMedicineGroup;
use App\Filament\Pharmacist\Resources\MedicineGroups\Pages\EditMedicineGroup;
use App\Filament\Pharmacist\Resources\MedicineGroups\Pages\ListMedicineGroups;
use App\Filament\Pharmacist\Resources\MedicineGroups\Schemas\MedicineGroupForm;
use App\Filament\Pharmacist\Resources\MedicineGroups\Tables\MedicineGroupsTable;
use App\Models\MedicineGroup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MedicineGroupResource extends Resource
{
    protected static ?string $model = MedicineGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MedicineGroupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MedicineGroupsTable::configure($table);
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
            'index' => ListMedicineGroups::route('/'),
            'create' => CreateMedicineGroup::route('/create'),
            'edit' => EditMedicineGroup::route('/{record}/edit'),
        ];
    }
}