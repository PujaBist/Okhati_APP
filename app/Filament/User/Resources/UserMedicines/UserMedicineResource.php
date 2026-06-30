<?php

namespace App\Filament\User\Resources\UserMedicines;

use App\Filament\User\Resources\UserMedicines\Pages\CreateUserMedicine;
use App\Filament\User\Resources\UserMedicines\Pages\EditUserMedicine;
use App\Filament\User\Resources\UserMedicines\Pages\ListUserMedicines;
use App\Filament\User\Resources\UserMedicines\Schemas\UserMedicineForm;
use App\Filament\User\Resources\UserMedicines\Tables\UserMedicinesTable;
use App\Models\UserMedicine;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UserMedicineResource extends Resource
{
    protected static ?string $model = UserMedicine::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return UserMedicineForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserMedicinesTable::configure($table);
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
            'index' => ListUserMedicines::route('/'),
            'create' => CreateUserMedicine::route('/create'),
            'edit' => EditUserMedicine::route('/{record}/edit'),
        ];
    }
}
