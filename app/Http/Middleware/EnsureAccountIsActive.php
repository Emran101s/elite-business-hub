<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Ends the session of an account that was deactivated while signed in. */
class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->status === 'Inactive') {
            Auth::guard('web')->logout();
            $request->session()->invalidate();

            return $request->is('api/*')
                ? response()->json(['message' => 'This account is inactive.'], 401)
                : redirect()->route('login');
        }

        return $next($request);
    }
}
