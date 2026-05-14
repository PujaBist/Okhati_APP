<?php

namespace App\Filament\Resources\Pharmacistdetails;

use App\Filament\Resources\Pharmacistdetails\Pages\CreatePharmacistdetail;
use App\Filament\Resources\Pharmacistdetails\Pages\EditPharmacistdetail;
use App\Filament\Resources\Pharmacistdetails\Pages\ListPharmacistdetails;
use App\Filament\Resources\Pharmacistdetails\Schemas\PharmacistdetailForm;
use App\Filament\Resources\Pharmacistdetails\Tables\PharmacistdetailsTable;
use App\Models\Pharmacistdetail;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PharmacistdetailResource extends Resource
{
    protected static ?string $model = Pharmacistdetail::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'details';

    public static function form(Schema $schema): Schema
    {
        return PharmacistdetailForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PharmacistdetailsTable::configure($table);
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
            'index' => ListPharmacistdetails::route('/'),
            'create' => CreatePharmacistdetail::route('/create'),
            'edit' => EditPharmacistdetail::route('/{record}/edit'),
        ];
    }
}
