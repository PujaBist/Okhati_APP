<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PharmacyOtp;
use App\Models\User;

class OtpGenerationController extends Controller
{
    /**
     * Show OTP generation page.
     */
    public function showGenerationPage()
    {
        $user = auth()->user();

        return view('auth.generate-otp');
    }

    /**
     * Generate OTP for user and store in pharmacy_otps table.
     * This OTP is what the patient shares with the pharmacist.
     */
    public function generate(Request $request)
    {
        $user = $request->user();

        // Invalidate any existing unused OTPs for this user
        PharmacyOtp::where('user_id', $user->id)
            ->where('used', false)
            ->update(['used' => true]);

        // Generate 6-digit OTP
        $otp = (string) random_int(100000, 999999);

        // Set expiry (10 minutes from now)
        $expiresAt = now()->addMinutes(10);

        // Save into pharmacy_otps table
        PharmacyOtp::create([
            'user_id'    => $user->id,
            'pharmacy_id' => null,
            'otp'        => $otp,
            'expires_at' => $expiresAt,
            'used'       => false,
        ]);

        // Also keep legacy users.otp in sync for backward compatibility
        $user->update([
            'otp'            => $otp,
            'otp_expires_at' => $expiresAt,
        ]);

        return response()->json([
            'success'    => true,
            'otp'        => $otp,
            'expires_at' => $expiresAt->toISOString(),
            'message'    => 'OTP generated successfully! Share this with your pharmacy.',
        ]);
    }

    /**
     * Resend / regenerate OTP.
     */
    public function resend(Request $request)
    {
        return $this->generate($request);
    }
}