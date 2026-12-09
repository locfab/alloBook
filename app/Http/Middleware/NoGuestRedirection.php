<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ported from the legacy "noGuestRed" middleware (which was unused and contained a dd()).
 * Alias: "noGuestRed" - guests are redirected to the login page.
 */
class NoGuestRedirection
{
    public function handle(Request $request, Closure $next, ?string $guard = null): Response
    {
        if (Auth::guard($guard)->guest()) {
            return redirect()->guest(route('login'));
        }

        return $next($request);
    }
}
