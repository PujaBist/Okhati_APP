<?php

namespace App\Filament\Pharmacist\Resources\Medicines;

use App\Filament\Pharmacist\Resources\Medicines\Pages\CreateMedicine;
use App\Filament\Pharmacist\Resources\Medicines\Pages\EditMedicine;
use App\Filament\Pharmacist\Resources\Medicines\Pages\ListMedicines;
use App\Filament\Pharmacist\Resources\Medicines\Schemas\MedicineForm;
use App\Filament\Pharmacist\Resources\Medicines\Tables\MedicinesTable;
use App\Models\Medicine;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MedicineResource extends Resource
{
    protected static ?string $model = Medicine::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MedicineForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MedicinesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
// ✅ Add these same 4 methods to MedicineResource
public static function canViewAny(): bool
{
    $pharmacy = auth()->user()?->pharmacy;
    return $pharmacy && $pharmacy->is_approved;
}

public static function canCreate(): bool
{
    $pharmacy = auth()->user()?->pharmacy;
    return $pharmacy && $pharmacy->is_approved;
}

public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
{
    $pharmacy = auth()->user()?->pharmacy;
    return $pharmacy && $pharmacy->is_approved;
}

public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
{
    $pharmacy = auth()->user()?->pharmacy;
    return $pharmacy && $pharmacy->is_approved;
}
    public static function getPages(): array
    {
        return [
            'index' => ListMedicines::route('/'),
            'create' => CreateMedicine::route('/create'),
            'edit' => EditMedicine::route('/{record}/edit'),
        ];
    }
}