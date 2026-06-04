<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pharmacy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PharmacyApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = Pharmacy::query();

        // Filters
        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }
        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        $pharmacies = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('pharmacy.index', compact('pharmacies'));
    }

    public function show(Pharmacy $pharmacy)
    {
        return view('admin.pharmacy.show', compact('pharmacy'));
    }

    public function approve(Pharmacy $pharmacy)
    {
        $pharmacy->update([
            'verification_status' => 'verified',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        Mail::to($pharmacy->email)->send(
            new \App\Mail\RegistrationApproved($pharmacy)
        );

        return redirect()->route('pharmacy.index')
            ->with('success', 'Pharmacy approved successfully!');
    }

    public function reject(Request $request, Pharmacy $pharmacy)
    {
        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $pharmacy->update([
            'verification_status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        Mail::to($pharmacy->email)->send(
            new \App\Mail\RegistrationRejected($pharmacy, $request->rejection_reason)
        );

        return redirect()->route('pharmacy.index')
            ->with('success', 'Pharmacy rejected successfully!');
    }
}