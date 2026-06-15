<?php

namespace App\Filament\Pharmacist\Resources\Medicines;

use App\Filament\Pharmacist\Resources\Medicines\Pages\CreateMedicine;
use App\Filament\Pharmacist\Resources\Medicines\Pages\ListMedicines;
use App\Filament\Pharmacist\Resources\Medicines\Schemas\MedicineForm;
use App\Filament\Pharmacist\Resources\Medicines\Tables\MedicinesTable;
use App\Models\Medicine;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use BackedEnum;
class MedicineResource extends Resource
{
    protected static ?string $model = Medicine::class;
// Change this line:
protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $recordTitleAttribute = 'name';

    // This query filter hides 'pending' items from non-admins
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user() && !auth()->user()->hasRole('admin')) {
            return $query->where('status', 'approved');
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return MedicineForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MedicinesTable::configure($table);
    }

    public static function canViewAny(): bool
    {
        return (bool) auth()->user()?->pharmacy?->is_approved;
    }

    public static function canCreate(): bool
    {
        return (bool) auth()->user()?->pharmacy?->is_approved;
    }

    public static function canEdit(Model $record): bool
    {
        return false; // Disable direct editing
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMedicines::route('/'),
            'create' => CreateMedicine::route('/create'),
        ];
    }
}