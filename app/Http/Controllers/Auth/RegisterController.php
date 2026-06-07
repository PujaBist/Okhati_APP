<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5',
            'role' => 'required',
        ]);

        // 1. Create user only
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            // ADD THIS: Set pharmacy_id to NULL (not linked yet)
            'pharmacy_id' => null,
            'otp' => null,
            'otp_expires_at' => null,
            'token' => null,
        ]);

        // 2. Assign role
        $user->assignRole($request->role);

        // 3. Login user immediately
        auth()->login($user);

        // 4. Redirect to STEP 2 (pharmacy profile)
        return redirect()->route('pharmacy.register');
    }
}