<?php

namespace App\Filament\Pharmacist\Resources\Generics;

use App\Filament\Pharmacist\Resources\Generics\Pages\CreateGeneric;
use App\Filament\Pharmacist\Resources\Generics\Pages\EditGeneric;
use App\Filament\Pharmacist\Resources\Generics\Pages\ListGenerics;
use App\Filament\Pharmacist\Resources\Generics\Schemas\GenericForm;
use App\Filament\Pharmacist\Resources\Generics\Tables\GenericsTable;
use App\Models\Generic;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GenericResource extends Resource
{
    protected static ?string $model = Generic::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return GenericForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GenericsTable::configure($table);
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
            'index' => ListGenerics::route('/'),
            'create' => CreateGeneric::route('/create'),
            'edit' => EditGeneric::route('/{record}/edit'),
        ];
    }
}