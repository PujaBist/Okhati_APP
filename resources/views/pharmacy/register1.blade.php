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

        <h1 class="text-2xl font-bold text-center mb-2">
            Complete Pharmacy Profile
        </h1>

        <p class="text-center text-gray-600 mb-6">
            Please complete your pharmacy details to continue
        </p>

        <form action="{{ route('pharmacy.store') }}" method="POST" enctype="multipart/form-data"
              class="space-y-6">
            @csrf

            <!-- BASIC PHARMACY INFO -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium">Pharmacy Name *</label>
                    <input type="text" name="pharmacy_name" required
                           class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Owner Name *</label>
                    <input type="text" name="owner_name" required
                           class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Phone *</label>
                    <input type="text" name="phone" required
                           class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Drug License Number *</label>
                    <input type="text" name="drug_license_number" required
                           class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Pharmacy Type *</label>
                    <select name="pharmacy_type" required class="w-full border rounded px-3 py-2">
                        <option value="retail">Retail</option>
                        <option value="wholesale">Wholesale</option>
                        <option value="hospital">Hospital</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium">Address *</label>
                    <textarea name="address" required class="w-full border rounded px-3 py-2"></textarea>
                </div>

            </div>

            <!-- DOCUMENT UPLOAD -->
            <div>
                <h2 class="text-lg font-semibold mb-3">Upload Documents</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="file" name="documents[drug_license]" class="border p-2">

                    <input type="file" name="documents[pharmacist_cert]" class="border p-2">

                    <input type="file" name="documents[pan_vat]" class="border p-2">

                    <input type="file" name="documents[citizenship]" class="border p-2">

                </div>
            </div>

            <!-- SUBMIT -->
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Complete Profile
                </button>
            </div>

        </form>
    </div>
</div>

</body>
</html>