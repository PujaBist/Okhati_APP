<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use App\Mail\SendOtpMail;

class OtpService
{
    public static function generate($user): void
    {
        $otp = rand(100000, 999999);

        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        Mail::to($user->email)->send(new SendOtpMail($otp));
    }
}