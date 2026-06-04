<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Filament\Notifications\Notification;
use Symfony\Component\HttpFoundation\Response;

class PharmacistProfileMiddleware
{
    public function handle(Request $request, Closure $next): Response
{
    $user = $request->user();

    // ✅ MOVE THIS TO TOP (before any $user-> calls)
    if (!$user) {
        return $next($request);
    }

    // Block pharmacy_staff from accessing pharmacist panel
    if ($user->hasRole('pharmacy_staff') || $user->hasRole('pharmacy_staff_unlinked')) {
        abort(403, 'You do not have access to the pharmacy owner panel. Only pharmacy owners can access this area.');
    }

    // Only apply to pharmacists
    if (!$user->hasRole('pharmacist')) {
        return $next($request);
    }

    // Don't check approval if already on login page or registration page
    $currentPath = $request->path();
    if (str_starts_with($currentPath, 'pharmacist/login') || 
        str_starts_with($currentPath, 'pharmacy/register')) {
        return $next($request);
    }

    $pharmacy = $user->pharmacy;

    // If no pharmacy exists → redirect to registration
    if (!$pharmacy) {
        return redirect()->route('pharmacy.register')
            ->with('error', 'Please complete your pharmacy profile.');
    }

    // If pharmacy is not approved → show notification and allow access
    if (!$pharmacy->is_approved) {
        Notification::make()
            ->title('Your Pharmacy is Pending Admin Approval')
            ->body('Your pharmacy profile has been submitted and is waiting for admin approval. You cannot access resources until approved.')
            ->warning()
            ->send();
        
        return $next($request);
    }

    // Profile exists and approved → allow access
    return $next($request);
}
}