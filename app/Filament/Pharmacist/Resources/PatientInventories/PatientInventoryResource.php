<?php

namespace App\Filament\Pharmacist\Resources\PatientInventories;

use App\Filament\Pharmacist\Resources\PatientInventories\Pages\CreatePatientInventory;
use App\Filament\Pharmacist\Resources\PatientInventories\Pages\EditPatientInventory;
use App\Filament\Pharmacist\Resources\PatientInventories\Pages\ListPatientInventories;
use App\Filament\Pharmacist\Resources\PatientInventories\Schemas\PatientInventoryForm;
use App\Filament\Pharmacist\Resources\PatientInventories\Tables\PatientInventoriesTable;
use App\Models\PatientInventory;
use App\Models\RestockRequest;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PatientInventoryResource extends Resource
{
    protected static ?string $model = PatientInventory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingCart;

    protected static ?string $navigationLabel = 'Patient Inventories';

    protected static ?string $recordTitleAttribute = 'name';

    // SP-13: show alert badge count on navigation
    public static function getNavigationBadge(): ?string
    {
        $pharmacyId = auth()->user()?->pharmacy_id;

        if (! $pharmacyId) return null;

        $count = PatientInventory::where('pharmacy_id', $pharmacyId)
            ->whereIn('alert_status', ['critical', 'low'])
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $pharmacyId = auth()->user()?->pharmacy_id;

        if (! $pharmacyId) return null;

        $hasCritical = PatientInventory::where('pharmacy_id', $pharmacyId)
            ->where('alert_status', 'critical')
            ->exists();

        return $hasCritical ? 'danger' : 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return PatientInventoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PatientInventoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListPatientInventories::route('/'),
            'create' => CreatePatientInventory::route('/create'),
            'edit'   => EditPatientInventory::route('/{record}/edit'),
        ];
    }
}