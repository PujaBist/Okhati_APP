<!DOCTYPE html>
<html>
<head>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="pt-24 bg-gray-100">

<!-- 🔥 FIXED HEADER (ALL PAGES) -->
<div class="fixed top-0 left-0 w-full bg-white shadow-md z-50">

  <!-- ALWAYS VISIBLE -->
  <div class="text-xl font-bold px-4 pt-2">
    File
  </div>

  <hr class="border-gray-200">

  <!-- ONLY HOME PAGE CONTENT -->
  @if (View::getSection('is_home'))
    <div class="flex justify-between items-center p-4">
      <h2 class="text-2xl font-bold">Okhati Sathi</h2>

      <a href="/login"
         class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow">
        Pharmacist Portal / Login
      </a>
    </div>
  @endif

</div>

<!-- PAGE CONTENT -->
<div>
  @yield('content')
</div>

</body>
</html>