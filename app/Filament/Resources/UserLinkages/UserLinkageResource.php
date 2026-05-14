<?php

namespace App\Filament\Resources\UserLinkages;

use App\Filament\Resources\UserLinkages\Pages\CreateUserLinkage;
use App\Filament\Resources\UserLinkages\Pages\EditUserLinkage;
use App\Filament\Resources\UserLinkages\Pages\ListUserLinkages;
use App\Filament\Resources\UserLinkages\Schemas\UserLinkageForm;
use App\Filament\Resources\UserLinkages\Tables\UserLinkagesTable;
use App\Models\UserLinkage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UserLinkageResource extends Resource
{
    protected static ?string $model = UserLinkage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'UserLink';

    public static function form(Schema $schema): Schema
    {
        return UserLinkageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserLinkagesTable::configure($table);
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
            'index' => ListUserLinkages::route('/'),
            'create' => CreateUserLinkage::route('/create'),
            'edit' => EditUserLinkage::route('/{record}/edit'),
        ];
    }
}
