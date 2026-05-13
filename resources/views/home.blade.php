@extends('layouts.app')

@section('is_home', true)

@section('content')

<!-- HERO -->
    <div class="flex flex-col md:flex-row items-center justify-between p-10 gap-10">

      <!-- LEFT -->
      <div class="md:w-1/2 space-y-6">

        <h1 class="text-5xl font-bold">
          Your Partner in Medicine Adherence.
        </h1>

        <p class="text-gray-600 text-xl">
          Empowering patients to never miss a dose, and giving pharmacists the tools to track and manage inventory seamlessly.
        </p>

        <div class="flex gap-6">
          <button class="px-6 py-3 bg-blue-300 text-white rounded-lg shadow-lg hover:bg-blue-600 transition">
            For Pharmacists
          </button>

          <button class="px-6 py-3 bg-blue-300 text-white rounded-lg shadow-lg hover:bg-blue-600 transition">
            Download
          </button>
        </div>

      </div>

      <!-- RIGHT -->
      <div class="md:w-1/2 flex justify-center">
        <img src="/images/image.jpg" class="w-100 rounded-lg shadow-lg">
      </div>

    </div>

  </div>

  <!-- =========================
       BOTTOM SECTION (GREY)
  ========================== -->
  <div class="bg-gray-200 p-10">

    <p class="text-center font-bold text-2xl mb-10">
      Why Okhati Sathi
    </p>

    <div class="flex flex-wrap justify-center gap-6">

      <!-- CARD 1 -->
      <div class="w-64 bg-white p-6 rounded-lg shadow">
        <h2 class="font-bold mb-2">Smart Reminders</h2>
        <p class="text-gray-600 text-sm">
          Timely push notifications for patients to ensure 100% adherence to prescriptions.
        </p>
      </div>

      <!-- CARD 2 -->
      <div class="w-64 bg-white p-6 rounded-lg shadow">
        <h2 class="font-bold mb-2">Inventory Tracking</h2>
        <p class="text-gray-600 text-sm">
          Real-time medicine stock management for pharmacies.
        </p>
      </div>

      <!-- CARD 3 -->
      <div class="w-64 bg-white p-6 rounded-lg shadow">
        <h2 class="font-bold mb-2">Patient Management</h2>
        <p class="text-gray-600 text-sm">
          Track patient prescriptions and medicine usage easily.
        </p>
      </div>

    </div>

  </div>

</div>
@endsection