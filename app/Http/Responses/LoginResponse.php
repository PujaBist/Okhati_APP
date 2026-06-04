<?php

namespace App\Http\Responses;

class LoginResponse
{
    /**
     * Create a new class instance.
     */


    public function toResponse($request)
    {
        return redirect('/admin/email.otp-verify');
    }
    public function __construct()
    {
        //
    }
}