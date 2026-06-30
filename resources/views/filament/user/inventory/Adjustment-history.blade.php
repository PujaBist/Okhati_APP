<div class="space-y-3">
    @forelse($adjustments as $adjustment)
        <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 pb-2">
            <div>
                <p class="font-medium text-sm">
                    {{ $adjustment->adjustment > 0 ? '+' : '' }}{{ $adjustment->adjustment }} units
                    <span class="text-xs text-gray-500">({{ ucfirst($adjustment->reason) }})</span>
                </p>
                <p class="text-xs text-gray-500">
                    {{ $adjustment->previous_stock }} → {{ $adjustment->new_stock }}
                    @if($adjustment->notes)
                        — {{ $adjustment->notes }}
                    @endif
                </p>
            </div>
            <span class="text-xs text-gray-400">
                {{ $adjustment->created_at->format('d M Y, h:i A') }}
            </span>
        </div>
    @empty
        <p class="text-sm text-gray-500">No adjustments recorded yet.</p>
    @endforelse
</div>