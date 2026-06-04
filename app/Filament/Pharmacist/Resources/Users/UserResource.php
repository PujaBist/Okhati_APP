<?php

namespace App\Filament\Pharmacist\Resources\Users;

use App\Filament\Pharmacist\Resources\Users\Pages\CreateUser;
use App\Filament\Pharmacist\Resources\Users\Pages\EditUser;
use App\Filament\Pharmacist\Resources\Users\Pages\ListUsers;
use App\Filament\Pharmacist\Resources\Users\Schemas\UserForm;
use App\Filament\Pharmacist\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    // CHANGE THIS: Replace getEloquentQuery() with getTableQuery()
  public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
{
    $user = auth()->user();
    $query = parent::getEloquentQuery();
    
    // If pharmacist (pharmacy owner), show only users linked to their pharmacy
    if ($user && $user->hasRole('pharmacist') && $user->pharmacy_id) {
        return $query->where('pharmacy_id', $user->pharmacy_id);
    }
    
    // If pharmacy staff, show only themselves
    if ($user && $user->hasRole('pharmacy_staff')) {
        return $query->where('id', $user->id);
    }
    
    // Default: show all
    return $query;
}

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }
public static function canViewAny(): bool
{
    $pharmacy = auth()->user()?->pharmacy;
    return $pharmacy && $pharmacy->is_approved;
}

public static function canCreate(): bool
{
    $pharmacy = auth()->user()?->pharmacy;
    return $pharmacy && $pharmacy->is_approved;
}

public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
{
    $pharmacy = auth()->user()?->pharmacy;
    return $pharmacy && $pharmacy->is_approved;
}

public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
{
    $pharmacy = auth()->user()?->pharmacy;
    return $pharmacy && $pharmacy->is_approved;
}
    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }

    public static function linkUserByOTP(string $phone, string $otp, int $pharmacyId): array
    {
        $user = User::where('phone', $phone)->first();
        
        if (!$user) {
            return ['success' => false, 'message' => 'User with this phone number not found.'];
        }

        if ($user->pharmacy_id) {
            return ['success' => false, 'message' => 'This user is already linked to a pharmacy.'];
        }

        if (!$user->otp || !$user->otp_expires_at) {
            return ['success' => false, 'message' => 'User has no active OTP.'];
        }

        if (now()->isAfter($user->otp_expires_at)) {
            return ['success' => false, 'message' => 'OTP has expired. User needs to generate a new OTP.'];
        }

        if ($user->otp !== $otp) {
            return ['success' => false, 'message' => 'Invalid OTP. Please check and try again.'];
        }

        $user->update([
            'pharmacy_id' => $pharmacyId,
            'otp' => null,
            'otp_expires_at' => null,
        ]);

        if (class_exists(\Spatie\Permission\Models\Role::class)) {
            $user->syncRoles(['pharmacy_staff']);
        }

        return ['success' => true, 'message' => 'User linked successfully to pharmacy!', 'user' => $user];
    }
}