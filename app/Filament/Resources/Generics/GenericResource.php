<?php

namespace App\Filament\Resources\Generics;

use App\Filament\Resources\Generics\Pages\CreateGeneric;
use App\Filament\Resources\Generics\Pages\EditGeneric;
use App\Filament\Resources\Generics\Pages\ListGenerics;
use App\Filament\Resources\Generics\Schemas\GenericForm;
use App\Filament\Resources\Generics\Tables\GenericsTable;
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

    protected static ?string $recordTitleAttribute = 'Generic';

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

    public static function getPages(): array
    {
        return [
            'index' => ListGenerics::route('/'),
            'create' => CreateGeneric::route('/create'),
            'edit' => EditGeneric::route('/{record}/edit'),
        ];
    }
}
