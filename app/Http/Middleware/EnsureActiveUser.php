<?php

// app/Http/Middleware/EnsureActiveUser.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->status !== 'active') {
            return redirect()->route('upgrade.notice');
        }

        return $next($request);
    }
}