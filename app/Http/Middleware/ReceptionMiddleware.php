<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReceptionMiddleware
{
    /**
     * Handle an incoming request.
     * Allows Receptionists and Admins to proceed.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || (! $user->isReceptionist() && ! $user->isAdmin())) {
            return redirect()->route('login')
                ->with('error', 'Unauthorized. Receptionist access required.');
        }

        return $next($request);
    }
}
