<div class="space-y-5 py-2">

    {{-- Basic Info --}}
    <div class="rounded-xl bg-gray-50 dark:bg-gray-700 p-5 space-y-3">
        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 dark:text-gray-400">Patient Details</p>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500">Full Name</p>
                <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ $link->user?->name ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500">Phone</p>
                <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ $link->user?->phone ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500">Email</p>
                <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ $link->user?->email ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 dark:text-gray-500">Linked On</p>
                <p class="text-sm font-semibold text-gray-800 dark:text-white">
                    {{ $link->linked_at?->format('d M Y, H:i') ?? '—' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Doses --}}
    <div class="rounded-xl bg-gray-50 dark:bg-gray-700 p-5 space-y-3">
        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 dark:text-gray-400">
            Medicine Doses
            <span class="ml-2 rounded-full bg-indigo-100 dark:bg-indigo-900 px-2 py-0.5 text-xs font-bold text-indigo-600 dark:text-indigo-300">
                {{ $link->user?->doses?->count() ?? 0 }}
            </span>
        </p>

        @forelse ($link->user?->doses ?? [] as $dose)
            <div class="rounded-lg bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 px-4 py-3 space-y-1">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-gray-800 dark:text-white">
                        {{ $dose->medicine?->name ?? 'Unknown Medicine' }}
                    </p>
                    <span class="rounded-full bg-blue-100 dark:bg-blue-900 px-2.5 py-0.5 text-xs font-medium text-blue-700 dark:text-blue-300">
                        {{ ucfirst(str_replace('_', ' ', $dose->frequency)) }}
                    </span>
                </div>
                <div class="flex gap-4 text-xs text-gray-500 dark:text-gray-400">
                    <span>Stock: <strong class="{{ $dose->stock <= 5 ? 'text-red-500' : 'text-green-600' }}">{{ $dose->stock }}</strong></span>
                    <span>Started: {{ $dose->start_datetime?->format('d M Y') }}</span>
                    <span>Reminder: {{ $dose->reminder ? 'On' : 'Off' }}</span>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-400 dark:text-gray-500">No doses recorded for this patient.</p>
        @endforelse
    </div>

</div>
