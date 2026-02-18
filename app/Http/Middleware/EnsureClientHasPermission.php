<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClientHasPermission
{
    /**
     * @param  array<int, string>  ...$permissions
     */
    public function handle(Request $request, Closure $next, ...$permissions): Response
    {
        $user = $request->user();

        if ($user === null) {
            abort(401);
        }

        if (! $user->isClient()) {
            return $next($request);
        }

        foreach ($permissions as $permission) {
            if (! $user->portalCan((string) $permission)) {
                abort(403);
            }
        }

        return $next($request);
    }
}

