<?php

namespace App\Filament\Pharmacist\Resources\Users\Pages;

use App\Filament\Pharmacist\Resources\Users\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $user = auth()->user();
        
        // If pharmacy owner, show only users linked to their pharmacy
        if ($user && $user->hasRole('pharmacy_owner') && $user->pharmacy_id) {
            return UserResource::getModel()::where('pharmacy_id', $user->pharmacy_id);
        }
        
        // If pharmacy staff, show only themselves
        if ($user && $user->hasRole('pharmacy_staff')) {
            return UserResource::getModel()::where('id', $user->id);
        }
        
        // Default: show all (for admin)
        return UserResource::getModel()::query();
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}