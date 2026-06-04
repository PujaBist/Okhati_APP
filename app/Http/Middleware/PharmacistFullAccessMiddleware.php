<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PharmacistFullAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Only pharmacists get this access
        if (!$user->hasRole('pharmacist')) {
            return abort(403, 'Unauthorized.');
        }

        $pharmacy = $user->pharmacy;

        // If pharmacy doesn't exist or not approved → deny full access
        if (!$pharmacy || !$pharmacy->is_approved) {
            return abort(403, 'Your pharmacy profile is awaiting admin approval. Full access is not yet available.');
        }

        // Approved → grant full access
        return $next($request);
    }
}