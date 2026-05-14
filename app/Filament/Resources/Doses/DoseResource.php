<?php

namespace App\Filament\Resources\Doses;

use App\Filament\Resources\Doses\Pages\CreateDose;
use App\Filament\Resources\Doses\Pages\EditDose;
use App\Filament\Resources\Doses\Pages\ListDoses;
use App\Filament\Resources\Doses\Schemas\DoseForm;
use App\Filament\Resources\Doses\Tables\DosesTable;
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

    protected static ?string $recordTitleAttribute = 'Dose';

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
