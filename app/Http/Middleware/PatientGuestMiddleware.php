<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PatientGuestMiddleware
{
    /**
     * Handle an incoming request.
     * Redirect authenticated patients away from guest-only pages (login/register).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('patient')->check()) {
            return redirect()->route('patient.dashboard');
        }

        return $next($request);
    }
}
