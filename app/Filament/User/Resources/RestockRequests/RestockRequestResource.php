<?php

namespace App\Filament\User\Resources\RestockRequests;

use App\Filament\User\Resources\RestockRequests\Pages\CreateRestockRequest;
use App\Filament\User\Resources\RestockRequests\Pages\EditRestockRequest;
use App\Filament\User\Resources\RestockRequests\Pages\ListRestockRequests;
use App\Filament\User\Resources\RestockRequests\Schemas\RestockRequestForm;
use App\Filament\User\Resources\RestockRequests\Tables\RestockRequestsTable;
use App\Models\RestockRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RestockRequestResource extends Resource
{
    protected static ?string $model = RestockRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return RestockRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RestockRequestsTable::configure($table);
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
            'index' => ListRestockRequests::route('/'),
            'create' => CreateRestockRequest::route('/create'),
            'edit' => EditRestockRequest::route('/{record}/edit'),
        ];
    }
}
