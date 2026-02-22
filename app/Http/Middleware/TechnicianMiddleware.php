<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TechnicianMiddleware
{
    /**
     * Handle an incoming request.
     * Allows Technicians and Admins to proceed.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || (! $user->isTechnician() && ! $user->isAdmin())) {
            return redirect()->route('login')
                ->with('error', 'Unauthorized. Technician access required.');
        }

        return $next($request);
    }
}
