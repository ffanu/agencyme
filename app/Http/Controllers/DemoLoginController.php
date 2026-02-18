<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class DemoLoginController extends Controller
{
    public function __invoke(string $type): RedirectResponse
    {
        if (! config('demo.enabled') || ! config('demo.auto_login')) {
            abort(404);
        }

        /** @var array<string, string> $accounts */
        $accounts = (array) config('demo.accounts', []);
        $email = $accounts[$type] ?? null;

        if (! is_string($email) || $email === '') {
            abort(404);
        }

        $user = User::query()->where('email', $email)->firstOrFail();

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}

