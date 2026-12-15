<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->isActive()) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Your account has been suspended. Please contact the administrator.');
        }

        $userRoleSlug = $user->role?->slug?->value;

        if (! in_array($userRoleSlug, $roles, true)) {
            abort(403, 'Access denied. You are not authorized to view this page.');
        }

        return $next($request);
    }
}