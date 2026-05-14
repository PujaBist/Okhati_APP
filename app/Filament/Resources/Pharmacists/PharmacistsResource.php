<?php

namespace App\Filament\Resources\Pharmacists;

use App\Filament\Resources\Pharmacists\Pages\CreatePharmacists;
use App\Filament\Resources\Pharmacists\Pages\EditPharmacists;
use App\Filament\Resources\Pharmacists\Pages\ListPharmacists;
use App\Filament\Resources\Pharmacists\Schemas\PharmacistsForm;
use App\Filament\Resources\Pharmacists\Tables\PharmacistsTable;
use App\Models\Pharmacists;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PharmacistsResource extends Resource
{
    protected static ?string $model = Pharmacists::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Pharam';

    public static function form(Schema $schema): Schema
    {
        return PharmacistsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PharmacistsTable::configure($table);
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
            'index' => ListPharmacists::route('/'),
            'create' => CreatePharmacists::route('/create'),
            'edit' => EditPharmacists::route('/{record}/edit'),
        ];
    }
}
