<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * @param  array<int, string>  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            abort(401);
        }

        $currentRole = $user->role;
        if ($currentRole instanceof \BackedEnum) {
            $currentRole = $currentRole->value;
        }

        if (! in_array((string) $currentRole, $roles, true)) {
            abort(403);
        }

        // A portal user must be attached to a client.
        if (in_array('client', $roles, true) && (string) $currentRole === 'client' && $user->client_id === null) {
            abort(403);
        }

        return $next($request);
    }
}

