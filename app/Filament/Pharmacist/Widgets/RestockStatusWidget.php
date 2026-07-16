<?php

namespace App\Filament\Pharmacist\Widgets;

use App\Models\RestockRequest;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class RestockStatusWidget extends BaseWidget
{
    protected static ?string $heading = 'Restock Requests';

    protected static ?string $description = 'Track all pending, approved, and rejected restock requests.';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $pharmacyId = auth()->user()->pharmacy?->id;

        return $table
            ->query(
                RestockRequest::query()
                    ->where('pharmacy_id', $pharmacyId)
                    ->with(['user'])
                    ->latest()
            )
            ->columns([
                TextColumn::make('user.name')
                    ->label('Patient')
                    ->weight('semibold')
                    ->searchable(),

                TextColumn::make('medicines_snapshot')
                    ->label('Medicines')
                    ->html()
                    ->getStateUsing(function ($record) {
                        $items = $record->medicines_snapshot;
                        if (empty($items) || ! is_array($items)) return '—';

                        return collect($items)->map(function ($item) {
                            $name = $item['medicine_name'] ?? 'Unknown';
                            $qty  = $item['suggested_qty'] ?? 0;
                            return "<strong>{$name}</strong>: {$qty} units";
                        })->implode('<br>');
                    }),

                TextColumn::make('quantity_to_dispatch')
                    ->label('Qty')
                    ->suffix(' units'),

                // SP-15: status with color
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'pending'   => 'warning',
                        'approved'  => 'success',
                        'rejected'  => 'danger',
                        'fulfilled' => 'info',
                        default     => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Requested')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),

                TextColumn::make('reviewed_at')
                    ->label('Responded')
                    ->dateTime('d M Y, h:i A')
                    ->placeholder('Awaiting response'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending'   => 'Pending',
                        'approved'  => 'Approved',
                        'rejected'  => 'Rejected',
                        'fulfilled' => 'Fulfilled',
                    ]),

                SelectFilter::make('user_id')
                    ->label('Patient')
                    ->relationship('user', 'name'),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('No restock requests yet')
            ->emptyStateIcon('heroicon-o-arrow-path');
    }
}