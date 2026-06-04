<x-filament-panels::page>
    <div class="space-y-5">

        {{-- Banner --}}
        <div class="rounded-2xl overflow-hidden shadow-xl">
            <div class="bg-gradient-to-br from-violet-600 via-indigo-600 to-blue-600 px-8 py-7">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-indigo-200 mb-1">Your Pharmacy</p>
                        <h1 class="text-2xl font-bold text-white">Patient Medication Status</h1>
                        <p class="mt-1 text-sm text-indigo-200">
                            Linked patients and their active medicine stock levels.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filament Table (proper bordered table with lines) --}}
        {{ $this->table }}

    </div>
</x-filament-panels::page>
