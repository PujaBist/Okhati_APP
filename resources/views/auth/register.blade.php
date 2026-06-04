@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-100 flex items-center justify-center">

    <!-- REGISTER CARD -->
    <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-2xl">

        <!-- HEADER -->
        <div class="text-center mb-6">

            <div class="flex items-center justify-center text-2xl font-bold text-blue-600 mb-4">
                <i class="fa-solid fa-pills mr-2"></i>
                Okhati Sathi
            </div>

            <h2 class="text-3xl font-bold text-blue-600">
                Create Account
            </h2>

            <p class="text-gray-500 text-sm mt-2">
                Register to access the pharmacy system
            </p>

        </div>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERROR MESSAGE -->
        @if($errors->any())
            <div class="bg-red-100 text-red-600 p-3 rounded mb-4 text-sm">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM -->
        <form method="POST" action="/register">

            @csrf

            <!-- NAME -->
            <div class="mb-4">

                <label class="block text-sm font-medium mb-1">
                    Full Name
                </label>

                <input
                    type="text"
                    name="name"
                    placeholder="Enter your full name"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >

            </div>

            <!-- EMAIL -->
            <div class="mb-4">

                <label class="block text-sm font-medium mb-1">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    placeholder="example@gmail.com"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >

            </div>

            <!-- PASSWORD -->
            <div class="mb-4">

                <label class="block text-sm font-medium mb-1">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter password"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >

            </div>

            <!-- CONFIRM PASSWORD -->
            <div class="mb-5">

                <label class="block text-sm font-medium mb-1">
                    Confirm Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Confirm password"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >

            </div>
            <!-- ROLE -->
<<select
    name="role"
    class="w-full border border-gray-300 rounded-lg p-3"
    required
>
    <option value="">Select Role</option>

    <option value="customer">
        Customer
    </option>

    <option value="pharmacist">
        Pharmacist
    </option>

    <option value="doctor">
        Doctor
    </option>

</select>

            <!-- BUTTON -->
            <button
                type="submit"
                class="w-full bg-blue-500 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold transition duration-300"
            >
                Create Account
            </button>

            <!-- LOGIN LINK -->
            <div class="text-center mt-5">

                <p class="text-sm text-gray-600">
                    Already have an account?
                </p>

                <a href="/login" class="text-blue-600 hover:underline text-sm font-medium">
                    Sign In
                </a>

            </div>
            

        </form>

    </div>

</div>

@endsection