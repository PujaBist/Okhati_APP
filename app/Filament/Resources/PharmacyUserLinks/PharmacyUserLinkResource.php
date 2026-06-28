<?php

namespace App\Filament\Resources\PharmacyUserLinks;

use App\Filament\Resources\PharmacyUserLinks\Pages\ListPharmacyUserLinks;
use App\Filament\Resources\PharmacyUserLinks\Tables\PharmacyUserLinksTable;
use App\Models\PharmacyUserLink;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PharmacyUserLinkResource extends Resource
{
    protected static ?string $model = PharmacyUserLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static ?string $navigationLabel = 'User-Provider Links';

    protected static ?string $modelLabel = 'User-Provider Link';

    public static function table(Table $table): Table
    {
        return PharmacyUserLinksTable::configure($table);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPharmacyUserLinks::route('/'),
        ];
    }
}