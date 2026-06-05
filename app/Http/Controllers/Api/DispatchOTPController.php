<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DispatchOTPController extends Controller
{
    /**
     * Generate OTP for dispatch authorization
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateOTP(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::findOrFail($request->user_id);

        // Generate 6-digit OTP
        $otp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP with 10-minute expiration
        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        // In production, you should send this OTP via SMS/Email
        // For now, we'll return it in the response (only for development)
        
        return response()->json([
            'success' => true,
            'message' => 'OTP generated successfully',
            'data' => [
                'otp' => $otp, // Remove this in production
                'expires_at' => $user->otp_expires_at,
            ]
        ]);
    }

    /**
     * Verify OTP (optional, can be used for pre-verification)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyOTP(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'otp' => 'required|string|size:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::findOrFail($request->user_id);

        // Check if OTP matches and is not expired
        if ($user->otp === $request->otp && $user->otp_expires_at && now()->lessThan($user->otp_expires_at)) {
            return response()->json([
                'success' => true,
                'message' => 'OTP is valid',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid or expired OTP',
        ], 400);
    }
}
