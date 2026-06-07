<?php

namespace App\Http\Controllers;

use App\Models\Pharmacy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PharmacyRegistrationController extends Controller
{
    public function create()
    {
        return view('pharmacy.step2-register');
    }
   

    public function store(Request $request)
    {
        // 1. Validation - Laravel automatically redirects back with errors and input on failure
        $validated = $request->validate([
            'pharmacy_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'drug_license_number' => 'required|string|max:255|unique:pharmacies,drug_license_number',
            'pharmacist_registration_number' => 'nullable|string|max:255',
            'pan_vat_number' => 'nullable|string|max:255',
            'pharmacy_type' => 'required|string|max:255',
            'documents' => 'required|array',
            'documents.*' => 'required|file|mimes:jpeg,png,pdf|max:10240',
        ]);

        $user = auth()->user();

        if ($user->pharmacy) {
            return redirect()->route('filament.pharmacist.pages.dashboard')
                ->with('error', 'Pharmacy profile already exists.');
        }

        try {
            DB::transaction(function () use ($request, $user) {
                // 2. Process Files
                $documents = [];
                if ($request->hasFile('documents')) {
                    foreach ($request->file('documents') as $key => $file) {
                        $documents[$key] = $file->store('pharmacy_docs', 'public');
                    }
                }

                // 3. Create Record
                Pharmacy::create([
                    'user_id' => $user->id,
                    'pharmacy_name' => $request->pharmacy_name,
                    'owner_name' => $request->owner_name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'drug_license_number' => $request->drug_license_number,
                    'pharmacist_registration_number' => $request->pharmacist_registration_number,
                    'pan_vat_number' => $request->pan_vat_number,
                    'pharmacy_type' => $request->pharmacy_type,
                    'profile_completed' => true,
                    'is_approved' => false,
                    'documents_path' => $documents,
                ]);
            });

            return redirect()->route('filament.pharmacist.pages.dashboard')
                ->with('success', 'Pharmacy profile submitted for review.');

        } catch (\Exception $e) {
            Log::error('Pharmacy registration error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'An error occurred during submission. Please try again.'])->withInput();
        }
    }
}