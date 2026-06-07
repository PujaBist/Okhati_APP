<div class="bg-white dark:bg-gray-800 p-5 rounded-2xl shadow-xl border w-full max-w-md">

    <h3 class="text-sm font-semibold mb-4 text-gray-700 dark:text-gray-300">
        Link New Patient
    </h3>

    <input
        type="text"
        wire:model="otp_code"
        maxlength="6"
        placeholder="Enter 6-digit OTP"
        class="w-full h-12 px-4 border-2 border-gray-300 rounded-md mb-3 focus:border-blue-500 focus:outline-none dark:bg-gray-900 dark:text-white"
    />

  
        <button
            wire:click="verifyOtp"
            style="
                width:50%;
                margin-top:12px;
                background:#2563eb;
                color:white;
                padding:10px;
                border-radius:8px;
                font-weight:bold;
            "
        >
            Verify & Link
        </button>

</div>