<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            if ($user->isExpiredBan()) {
                $user->reactivate('Temporary ban expired.'); // lazy un-ban, logged
            }

            if (! $user->isActive()) {
                return response()->json([
                    'message'      => $user->isBanned() ? 'Your account has been banned.'
                                                        : 'Your account has been deactivated.',
                    'reason'       => $user->statusLogs()->first()?->reason,
                    'banned_until' => $user->banned_until?->toIso8601String(),
                ], 403);
            }
        }

        return $next($request);
    }
}