<x-filament-panels::page>
    <div class="max-w-xl mx-auto">
        <div class="rounded-2xl overflow-hidden shadow-xl ring-1 ring-gray-200 dark:ring-gray-700">

            {{-- Banner --}}
            <div class="bg-gradient-to-br from-emerald-500 via-green-500 to-teal-600 px-8 py-8">
                <div class="mb-1 text-xs font-semibold uppercase tracking-widest text-emerald-100">
                    Patient Management
                </div>
                <h1 class="text-2xl font-bold text-white">Link a Patient</h1>
                <p class="mt-1 text-sm text-emerald-100 max-w-sm">
                    Enter the 6-digit OTP to securely connect the patient to your pharmacy.
                </p>
            </div>

            {{-- Form Area --}}
            <div class="bg-white dark:bg-gray-800 px-8 py-8 space-y-6">

                {{-- Info badge --}}
                <div class="flex items-center gap-3 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 px-4 py-3">
                    <div class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></div>
                    <p class="text-sm text-emerald-700 dark:text-emerald-300 font-medium">
                        OTP expires in 5 minutes · Single use only
                    </p>
                </div>

                {{-- Form --}}
                <form wire:submit="linkPatient" class="space-y-5">
                    {{ $this->form }}

                    <x-filament::actions
                        :actions="$this->getFormActions()"
                        alignment="start"
                    />
                </form>

            </div>
        </div>
    </div>
</x-filament-panels::page>
