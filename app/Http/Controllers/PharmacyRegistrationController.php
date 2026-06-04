<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePharmacyRequest;
use App\Models\Pharmacy;
use Illuminate\Support\Facades\Log;

class PharmacyRegistrationController extends Controller
{
    public function create()
    {
        return view('pharmacy.register');
    }public function store(StorePharmacyRequest $request)
{
    $request->validate([
        'pharmacy_name' => 'required|string|max:255',
        'owner_name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'address' => 'required|string',
        'drug_license_number' => 'required|string|max:255|unique:pharmacies,drug_license_number',
        'pharmacist_registration_number' => 'nullable|string|max:255',
        'pan_vat_number' => 'nullable|string|max:255',
        'pharmacy_type' => 'required|string|max:255',
        
        'documents.*' => 'nullable|file|max:10240',
    ]);

    $user = auth()->user();

    // Prevent duplicate pharmacy
    if ($user->pharmacy) {
        return redirect()->route('filament.pharmacist.pages.dashboard')
            ->with('error', 'Pharmacy profile already exists.');
    }

    try {
        $pharmacy = Pharmacy::create([
            'user_id' => $user->id,
            'pharmacy_name' => $request->pharmacy_name,
            'owner_name' => $request->owner_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'drug_license_number' => $request->drug_license_number,
            'pharmacist_registration_number' => $request->pharmacist_registration_number,
            'pan_vat_number' => $request->pan_vat_number,
            'pharmacy_type' => $request->pharmacy_type,
            'province' => $request->province,
            'district' => $request->district,
            'municipality' => $request->municipality,
            'ward_number' => $request->ward_number,
            'profile_completed' => true,
            'is_approved' => false,
            'documents_path' => [],
        ]);

        // Upload documents
        $documents = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $key => $file) {
                $documents[$key] = $file->store('pharmacy_docs', 'public');
            }
        }
        $pharmacy->update(['documents_path' => $documents]);

        return redirect()->route('filament.pharmacist.pages.dashboard')
            ->with('success', 'Pharmacy profile submitted for review.');

    } catch (\Illuminate\Database\QueryException $e) {
        // Handle duplicate entry error
        if ($e->getCode() === '23000') {
            return back()->withErrors([
                'drug_license_number' => 'This drug license number is already registered. Please use a different one.',
            ])->withInput();
        }

        // Log other errors
        \Log::error('Pharmacy registration error: ' . $e->getMessage());
        return back()->withErrors('An error occurred while submitting your profile. Please try again.')->withInput();
    }
}
}