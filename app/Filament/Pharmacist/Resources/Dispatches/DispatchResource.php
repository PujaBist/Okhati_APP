<?php

namespace App\Filament\Pharmacist\Resources\Dispatches;

use App\Filament\Pharmacist\Resources\Dispatches\Pages\CreateDispatch;
use App\Filament\Pharmacist\Resources\Dispatches\Pages\EditDispatch;
use App\Filament\Pharmacist\Resources\Dispatches\Pages\ListDispatches;
use App\Filament\Pharmacist\Resources\Dispatches\Schemas\DispatchForm;
use App\Filament\Pharmacist\Resources\Dispatches\Tables\DispatchesTable;
use App\Models\Dispatch;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DispatchResource extends Resource
{
    protected static ?string $model = Dispatch::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return DispatchForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DispatchesTable::configure($table);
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

    public static function getRelations(): array
    {
        return [
            \App\Filament\Pharmacist\Resources\Dispatches\RelationManagers\LogsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDispatches::route('/'),
            'create' => CreateDispatch::route('/create'),
            'view' => \App\Filament\Pharmacist\Resources\Dispatches\Pages\ViewDispatch::route('/{record}'),
            'edit' => EditDispatch::route('/{record}/edit'),
        ];
    }
}