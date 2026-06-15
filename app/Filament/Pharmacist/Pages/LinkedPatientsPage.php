<?php

namespace App\Filament\Pharmacist\Pages;
use BackedEnum;
use App\Filament\Pharmacist\Resources\PatientInventories\PatientInventoryResource;
use App\Models\PharmacyUserLink;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Support\Icons\Heroicon;

class LinkedPatientsPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationLabel = 'Linked Patients';
protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';
  

    protected string $view = 'filament.pharmacist.pages.linked-patients-page';

    public function table(Table $table): Table
    {
        $pharmacyId = auth()->user()?->pharmacy?->id;

        return $table
            ->query(PharmacyUserLink::query()
                ->with(['user.doses.medicine'])
                ->when($pharmacyId, fn ($q) => $q->where('pharmacy_id', $pharmacyId))
            )
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Patient Details')
                    ->weight('bold')
                    ->action(function (PharmacyUserLink $record) use ($pharmacyId) {
                        // 1. Sync the data
                        \App\Models\PatientInventory::syncFromDoses($record->user_id, $pharmacyId);

                        // 2. Redirect to the index with filter
                        return redirect()->to(
                            PatientInventoryResource::getUrl('index', [
                                'tableFilters' => [
                                    'user_id' => [
                                        'value' => $record->user_id
                                    ]
                                ]
                            ])
                        );
                    }),
                
                Tables\Columns\TextColumn::make('medicines')
                    ->label('Prescriptions')
                    ->getStateUsing(fn ($record) => $record->user?->doses?->pluck('medicine.name')->implode(', ') ?? 'No prescriptions'),
                
                Tables\Columns\TextColumn::make('linked_at')
                    ->label('Linked On')
                    ->date('d M Y'),
            ]);
    }
}