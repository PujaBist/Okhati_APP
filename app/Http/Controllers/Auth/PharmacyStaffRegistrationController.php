<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PharmacyStaffRegistrationController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.pharmacy-staff-register');
    }

    public function register(Request $request)
    {
        $request->validate([
           
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone',
            'password' => 'required|min:8|confirmed',
        ]);

        // Create user with pharmacy_id = NULL (not linked yet)
        $user = User::create([
         
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'pharmacy_id' => null,  // Not linked to any pharmacy
            'otp' => null,
            'otp_expires_at' => null,
            'token' => null,
        ]);

        // Assign role
        $user->assignRole('pharmacy_staff_unlinked');

        // Login user
        auth()->login($user);

        // Redirect to OTP generation page
        return redirect()->route('otp.generate.page')
            ->with('success', 'Account created! Generate OTP to link to pharmacy.');
    }
}