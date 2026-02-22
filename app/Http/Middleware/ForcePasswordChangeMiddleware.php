<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChangeMiddleware
{
    /**
     * Routes that are exempt from the force-redirect.
     * Users must still be able to change their password and log out.
     */
    protected array $except = [
        'password.change',
        'password.update',
        'logout',
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->mustChangePassword() && ! $this->isExempt($request)) {
            return redirect()->route('password.change')
                ->with('warning', 'You must change your password before continuing.');
        }

        return $next($request);
    }

    /**
     * Check if the current route is exempt from the redirect.
     */
    protected function isExempt(Request $request): bool
    {
        $currentRoute = $request->route()?->getName();

        return in_array($currentRoute, $this->except, true);
    }
}
