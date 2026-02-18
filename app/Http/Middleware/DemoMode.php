<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('demo.enabled')) {
            return $next($request);
        }

        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return $next($request);
        }

        // Always allow authentication endpoints so the demo remains usable.
        $path = $request->path(); // no leading slash
        if (in_array($path, ['login', 'logout'], true)) {
            return $next($request);
        }

        if (config('demo.block_uploads') && $request->files->count() > 0) {
            return $this->deny($request, 'Demo mode: file uploads are disabled.');
        }

        if (config('demo.block_delete') && $request->isMethod('DELETE')) {
            return $this->deny($request, 'Demo mode: delete actions are disabled.');
        }

        $routeName = $request->route()?->getName();

        // Block sensitive operations that can break a public demo quickly.
        $blockedRouteNames = [
            'admin.settings.update',
            'profile.update',
            'profile.destroy',
            'password.update',
            // Prevent creating/deleting portal users on a shared public demo.
            'admin.clients.users.store',
            'admin.clients.users.update',
            'admin.clients.users.destroy',
        ];

        if (is_string($routeName) && in_array($routeName, $blockedRouteNames, true)) {
            return $this->deny($request, 'Demo mode: this action is disabled.');
        }

        return $next($request);
    }

    private function deny(Request $request, string $message): Response
    {
        if ($request->expectsJson()) {
            abort(403, $message);
        }

        /** @var RedirectResponse $response */
        $response = redirect()->back()->with('status', $message);

        return $response;
    }
}

