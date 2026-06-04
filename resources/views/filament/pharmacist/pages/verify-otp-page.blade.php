<x-filament-panels::page>
    <div class="space-y-6">
        <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                Verify OTP
            </h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                Enter the user ID, pharmacy ID, and OTP code.
            </p>
        </div>

        <form wire:submit="verifyOtp" class="grid gap-y-6">
            {{ $this->form }}

            <x-filament::actions
                :actions="$this->getFormActions()"
                alignment="start"
            />
        </form>
    </div>
</x-filament-panels::page>