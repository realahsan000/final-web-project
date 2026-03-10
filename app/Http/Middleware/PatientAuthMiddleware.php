<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PatientAuthMiddleware
{
    /**
     * Handle an incoming request.
     * Only authenticated patients with portal access may proceed.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('patient')->check()) {
            return redirect()->route('patient.login')
                ->with('error', 'Please log in to access the Patient Portal.');
        }

        // Ensure portal is still enabled for this patient
        $patient = Auth::guard('patient')->user();
        if (! $patient->portal_enabled) {
            Auth::guard('patient')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('patient.login')
                ->with('error', 'Your portal access has been disabled. Please contact the lab.');
        }

        return $next($request);
    }
}
