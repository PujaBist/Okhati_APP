<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacist Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10">

<div class="max-w-6xl mx-auto bg-white p-8 rounded shadow">

    <h1 class="text-2xl font-bold mb-6">
        Pharmacist Registration
    </h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pharmacists.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            {{-- Pharmacy Name --}}
            <div>
                <input type="text"
                       name="pharmacy_name"
                       placeholder="Pharmacy Name *"
                       value="{{ old('pharmacy_name') }}"
                       class="w-full border p-2 rounded"
                       required>
            </div>

            {{-- Phone --}}
            <div>
                <input type="text"
                       name="phone"
                       placeholder="Phone *"
                       value="{{ old('phone') }}"
                       class="w-full border p-2 rounded"
                       required>
            </div>

            {{-- Owner Name --}}
            <div>
                <input type="text"
                       name="owner_name"
                       placeholder="Owner Name *"
                       value="{{ old('owner_name') }}"
                       class="w-full border p-2 rounded"
                       required>
            </div>

            {{-- Address --}}
            <div class="md:col-span-3">
                <textarea name="address"
                          placeholder="Address *"
                          class="w-full border p-2 rounded"
                          required>{{ old('address') }}</textarea>
            </div>

            {{-- PAN/VAT --}}
            <div>
                <input type="text"
                       name="pan_vat_number"
                       placeholder="PAN/VAT Number"
                       value="{{ old('pan_vat_number') }}"
                       class="w-full border p-2 rounded">
            </div>

            {{-- DDA License Number --}}
            <div>
                <input type="text"
                       name="dda_license_number"
                       placeholder="DDA License Number"
                       value="{{ old('dda_license_number') }}"
                       class="w-full border p-2 rounded">
            </div>

            {{-- Citizenship Number --}}
            <div>
                <input type="text"
                       name="citizenship_number"
                       placeholder="Citizenship Number"
                       value="{{ old('citizenship_number') }}"
                       class="w-full border p-2 rounded">
            </div>

            {{-- Pharmacist Name --}}
            <div>
                <input type="text"
                       name="pharmacist_name"
                       placeholder="Pharmacist Name *"
                       value="{{ old('pharmacist_name') }}"
                       class="w-full border p-2 rounded"
                       required>
            </div>

            {{-- Pharmacy Council Number --}}
            <div>
                <input type="text"
                       name="pharmacy_council_number"
                       placeholder="Pharmacy Council Number"
                       value="{{ old('pharmacy_council_number') }}"
                       class="w-full border p-2 rounded">
            </div>

            {{-- Qualification --}}
            <div>
                <input type="text"
                       name="qualification"
                       placeholder="Qualification"
                       value="{{ old('qualification') }}"
                       class="w-full border p-2 rounded">
            </div>

            {{-- Verified --}}
            <div>
                <label class="flex items-center gap-2 border p-2 rounded h-full">
                    <input type="checkbox"
                           name="is_verified"
                           value="1"
                           {{ old('is_verified') ? 'checked' : '' }}>
                    Verified
                </label>
            </div>

            {{-- Verification Notes --}}
            <div>
                <textarea name="verification_notes"
                          placeholder="Verification Notes"
                          class="w-full border p-2 rounded">{{ old('verification_notes') }}</textarea>
            </div>

        </div>

        {{-- File Uploads --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">

            {{-- DDA License File --}}
            <div>
                <label class="block mb-1 font-medium">
                    DDA License File
                </label>

                <input type="file"
                       name="dda_license_file"
                       class="w-full border p-2 rounded">
            </div>

            {{-- Pharmacist Certificate --}}
            <div>
                <label class="block mb-1 font-medium">
                    Pharmacist Certificate
                </label>

                <input type="file"
                       name="pharmacist_certificate"
                       class="w-full border p-2 rounded">
            </div>

            {{-- Company Registration File --}}
            <div>
                <label class="block mb-1 font-medium">
                    Company Registration File
                </label>

                <input type="file"
                       name="company_registration_file"
                       class="w-full border p-2 rounded">
            </div>

        </div>

        {{-- Submit Button --}}
        <div class="mt-6">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
                Submit
            </button>
        </div>

    </form>

</div>

</body>
</html>