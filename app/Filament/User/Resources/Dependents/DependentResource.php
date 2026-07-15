<?php

namespace App\Filament\User\Resources\Dependents;

use App\Filament\User\Resources\Dependents\Pages\CreateDependent;
use App\Filament\User\Resources\Dependents\Pages\EditDependent;
use App\Filament\User\Resources\Dependents\Pages\ListDependents;
use App\Filament\User\Resources\Dependents\Schemas\DependentForm;
use App\Filament\User\Resources\Dependents\Tables\DependentsTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DependentResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    

    protected static ?string $navigationLabel = 'Family & Guardians';

    protected static ?string $modelLabel = 'Dependent';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $slug = 'dependents';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereIn(
                'id',
                auth()->user()->dependents()->pluck('users.id')
            );
    }

    public static function form(Schema $schema): Schema
    {
        return DependentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DependentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDependents::route('/'),

            // Remove these if you don't want Create/Edit pages.
            'create' => CreateDependent::route('/create'),
            'edit' => EditDependent::route('/{record}/edit'),
        ];
    }
}