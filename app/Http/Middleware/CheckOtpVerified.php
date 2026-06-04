<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckOtpVerified
{
 public function handle($request, Closure $next)
{
    if (! auth()->check()) {
        return $next($request);
    }

    if ($request->is('admin/login') || $request->is('admin/otp-verify')) {
        return $next($request);
    }

    return $next($request);
}
}