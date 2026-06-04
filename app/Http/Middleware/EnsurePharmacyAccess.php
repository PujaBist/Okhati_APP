<?php

namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;

class EnsurePharmacyAccess
{public function handle($request, Closure $next)
{
    $user = auth()->user();

    if (!$user) {
        return redirect('/login');
    }

    $pharmacy = $user->pharmacy;

    // STEP 1: No pharmacy → force Step 2
   if (!$pharmacy) {
    return redirect('/pharmacy/complete-profile');
}

if (!$pharmacy->profile_completed) {
    return redirect('/pharmacy/complete-profile');
}

if (!$pharmacy->is_approved) {
    return $next($request); // allow dashboard, block via UI
}
}
}