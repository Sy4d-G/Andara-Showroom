<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request by validating the authenticated user's role.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null || $roles === [] || ! $user->hasRole(...$roles)) {
            abort(403, 'Peran akun Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
