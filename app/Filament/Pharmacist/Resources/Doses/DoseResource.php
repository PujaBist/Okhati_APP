<?php

namespace App\Filament\Pharmacist\Resources\Doses;

use App\Filament\Pharmacist\Resources\Doses\Pages\CreateDose;
use App\Filament\Pharmacist\Resources\Doses\Pages\EditDose;
use App\Filament\Pharmacist\Resources\Doses\Pages\ListDoses;
use App\Filament\Pharmacist\Resources\Doses\Schemas\DoseForm;
use App\Filament\Pharmacist\Resources\Doses\Tables\DosesTable;
use App\Models\Dose;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DoseResource extends Resource
{
    protected static ?string $model = Dose::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';
// ✅ Add these methods to DoseResource
public static function canViewAny(): bool
{
    $pharmacy = auth()->user()?->pharmacy;
    return $pharmacy && $pharmacy->is_approved;
}
public static function shouldRegisterNavigation(): bool
{
    // Return false to hide it from the sidebar
    return false;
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
    public static function form(Schema $schema): Schema
    {
        return DoseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DosesTable::configure($table);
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
            'index' => ListDoses::route('/'),
            'create' => CreateDose::route('/create'),
            'edit' => EditDose::route('/{record}/edit'),
        ];
    }
}