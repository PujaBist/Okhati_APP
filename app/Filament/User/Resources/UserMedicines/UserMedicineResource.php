<?php

namespace App\Filament\User\Resources\UserMedicines;

use App\Filament\User\Resources\UserMedicines\Pages\CreateUserMedicine;
use App\Filament\User\Resources\UserMedicines\Pages\EditUserMedicine;
use App\Filament\User\Resources\UserMedicines\Pages\ListUserMedicines;
use App\Filament\User\Resources\UserMedicines\Schemas\UserMedicineForm;
use App\Filament\User\Resources\UserMedicines\Tables\UserMedicinesTable;
use App\Models\UserMedicine;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UserMedicineResource extends Resource
{
    protected static ?string $model = UserMedicine::class;

    protected static string | \BackedEnum | null $navigationIcon = Heroicon::OutlinedBeaker;

    protected static ?string $navigationLabel = 'My Medicines';

    protected static ?string $modelLabel = 'Medicine';

    public static function form(Schema $schema): Schema
    {
        return UserMedicineForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserMedicinesTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        // Every user only sees and manages their own tracked medicines
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListUserMedicines::route('/'),
            'create' => CreateUserMedicine::route('/create'),
            'edit'   => EditUserMedicine::route('/{record}/edit'),
        ];
    }
}