<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Pharmacy Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-8">

        <h1 class="text-2xl font-bold text-center mb-6">
            Complete Pharmacy Profile
        </h1>

        {{-- SHOW ALL ERRORS --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pharmacy.register.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf

            <!-- ================= BASIC INFO ================= -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- Pharmacy Name -->
                <div>
                    <label class="block text-sm font-medium">Pharmacy Name *</label>
                    <input type="text" name="pharmacy_name"
                           value="{{ old('pharmacy_name') }}"
                           class="w-full border rounded px-3 py-2">
                    @error('pharmacy_name')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Owner Name -->
                <div>
                    <label class="block text-sm font-medium">Owner Name *</label>
                    <input type="text" name="owner_name"
                           value="{{ old('owner_name') }}"
                           class="w-full border rounded px-3 py-2">
                    @error('owner_name')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-medium">Phone *</label>
                    <input type="text" name="phone"
                           value="{{ old('phone') }}"
                           class="w-full border rounded px-3 py-2">
                    @error('phone')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address -->
                <div>
                    <label class="block text-sm font-medium">Address *</label>
                    <input type="text" name="address"
                           value="{{ old('address') }}"
                           class="w-full border rounded px-3 py-2">
                    @error('address')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Drug License -->
                <div>
                    <label class="block text-sm font-medium">Drug License Number *</label>
                    <input type="text" name="drug_license_number"
                           value="{{ old('drug_license_number') }}"
                           class="w-full border rounded px-3 py-2">
                    @error('drug_license_number')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pharmacist Registration -->
                <div>
                    <label class="block text-sm font-medium">Pharmacist Registration Number *</label>
                    <input type="text" name="pharmacist_registration_number"
                           value="{{ old('pharmacist_registration_number') }}"
                           class="w-full border rounded px-3 py-2">
                    @error('pharmacist_registration_number')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- PAN / VAT -->
                <div>
                    <label class="block text-sm font-medium">PAN / VAT Number *</label>
                    <input type="text" name="pan_vat_number"
                           value="{{ old('pan_vat_number') }}"
                           class="w-full border rounded px-3 py-2">
                    @error('pan_vat_number')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pharmacy Type -->
                <div>
                    <label class="block text-sm font-medium">Pharmacy Type *</label>
                    <select name="pharmacy_type"
                            class="w-full border rounded px-3 py-2">

                        <option value="">Select Type</option>
                        <option value="retail" {{ old('pharmacy_type') == 'retail' ? 'selected' : '' }}>Retail</option>
                        <option value="wholesale" {{ old('pharmacy_type') == 'wholesale' ? 'selected' : '' }}>Wholesale</option>
                        <option value="hospital" {{ old('pharmacy_type') == 'hospital' ? 'selected' : '' }}>Hospital</option>
                    </select>

                    @error('pharmacy_type')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- ================= DOCUMENTS ================= -->
            <div>
                <h2 class="text-lg font-semibold mb-4">Upload Documents</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label>Drug License *</label>
                        <input type="file" name="documents[drug_license]"
                               class="border p-2 w-full">
                        @error('documents.drug_license')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label>Pharmacist Certificate *</label>
                        <input type="file" name="documents[pharmacist_cert]"
                               class="border p-2 w-full">
                        @error('documents.pharmacist_cert')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label>PAN / VAT *</label>
                        <input type="file" name="documents[pan_vat]"
                               class="border p-2 w-full">
                        @error('documents.pan_vat')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label>Citizenship *</label>
                        <input type="file" name="documents[citizenship]"
                               class="border p-2 w-full">
                        @error('documents.citizenship')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label>Store Photo *</label>
                        <input type="file" name="documents[store_photo]"
                               class="border p-2 w-full">
                        @error('documents.store_photo')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- SUBMIT -->
            <div class="text-right">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Submit Pharmacy Profile
                </button>
            </div>
            @if($errors->any())
    <div style="color: red; background: #fee; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
        <strong>Error:</strong>
        <ul style="margin: 10px 0;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        </form>
    </div>
</div>

</body>
</html>