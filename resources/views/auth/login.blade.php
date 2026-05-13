@extends('layouts.app')

@section('content')

<!-- LOGIN SECTION -->
<div id="login-view" class="fixed inset-0 overflow-hidden bg-gray-100 flex items-center justify-center">

    <!-- LOGIN CARD -->
    <div class="bg-white w-96 p-8 rounded-2xl shadow-2xl">

        <!-- HEADER -->
        <div class="text-center mb-6">

            <div class="flex items-center justify-center text-2xl font-bold text-blue-600 mb-4">
                <i class="fa-solid fa-pills mr-2"></i>
                Okhati Sathi
            </div>

            <h2 class="text-2xl font-bold text-blue-600">
                Pharma Portal
            </h2>

            <p class="text-muted text-sm mt-2">
                Secure login for pharmacists
            </p>

        </div>

       

        <!-- FORM -->
        <form method="POST" action="/login">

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
            <p class="text-red-500 text-4xl mb-4">
                {{ session('error') }}
            </p>
        @endif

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

    </div>

</div>

@endsection