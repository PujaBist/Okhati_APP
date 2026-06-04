<!-- FORM -->
<form method="POST" action="{{ url('/login') }}">

    @csrf

    <!-- EMAIL -->
    <div class="mb-4">

        <label class="block text-sm font-medium mb-1">
            Email Address
        </label>

        <input 
            type="email"
            name="email"
            placeholder="pharma@okhati.com"
            class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
            required
        >

    </div>

    <!-- PASSWORD -->
    <div class="mb-5">

        <label class="block text-sm font-medium mb-1">
            Password
        </label>

        <input 
            type="password"
            name="password"
            placeholder="••••••••"
            class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
            required
        >

    </div>

    <!-- ERROR MESSAGE -->
    @if(session('error'))
        <div class="bg-red-100 text-red-600 p-3 rounded mb-4 text-sm">
            {{ session('error') }}
        </div>
    @endif


    <p class="text-center mt-6 text-sm text-gray-600">
    Are you pharmacy staff? 
    <a href="{{ route('pharmacy-staff.register') }}" class="text-blue-600 hover:text-blue-800 font-medium">
        Register here
    </a>
</p>

    <!-- BUTTON -->
    <button 
        type="submit"
        class="w-full bg-blue-500 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold transition duration-300"
    >
        Login to Dashboard
    </button>

    <!-- BACK -->
    <div class="text-center mt-4">
        <a href="/" class="text-sm text-blue-600 hover:underline">
            Back to Home
        </a>
    </div>

</form>