<x-filament-panels::page>
    <div class="max-w-xl mx-auto space-y-5">

        {{-- Banner --}}
        <div class="rounded-2xl overflow-hidden shadow-xl">
            <div class="bg-gradient-to-br from-blue-500 via-indigo-500 to-violet-600 px-8 py-8">
                <div class="mb-1 text-xs font-semibold uppercase tracking-widest text-blue-100">
                    Patient Linking
                </div>
                <h1 class="text-2xl font-bold text-white">Your Linking Code</h1>
                <p class="mt-1 text-sm text-blue-100 max-w-sm">
                    Click the button to generate a one-time code. Share it with your pharmacist to link your account.
                </p>
            </div>
        </div>

        {{-- OTP Display — shown after generation --}}
        @if ($this->generatedOtp)
            <div class="rounded-2xl bg-white dark:bg-gray-800 shadow-xl ring-2 ring-emerald-400 overflow-hidden">

                <div class="bg-emerald-500 px-6 py-2.5">
                    <p class="text-xs font-semibold uppercase tracking-widest text-white">
                        Share this code with your pharmacist
                    </p>
                </div>

                <div class="px-8 py-10 text-center space-y-4">
                    <div class="inline-flex items-center justify-center rounded-2xl bg-gray-50 dark:bg-gray-700 px-10 py-6 ring-2 ring-emerald-300">
                        <span class="text-6xl font-black tracking-[0.35em] text-emerald-600 dark:text-emerald-400 font-mono select-all">
                            {{ $this->generatedOtp }}
                        </span>
                    </div>

                    <p class="text-sm text-gray-400 dark:text-gray-500">
                        Expires at <strong>{{ $this->expiresAt }}</strong> &nbsp;·&nbsp; Valid for 5 minutes &nbsp;·&nbsp; Single use
                    </p>
                </div>
            </div>

        {{-- Placeholder before generation --}}
        @else
            <div class="rounded-2xl bg-white dark:bg-gray-800 shadow-sm ring-1 ring-gray-200 dark:ring-gray-700">
                <div class="px-8 py-12 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        No OTP generated yet. Click <strong>"Generate OTP"</strong> above to get your code.
                    </p>
                </div>
            </div>
        @endif

    </div>
</x-filament-panels::page>
