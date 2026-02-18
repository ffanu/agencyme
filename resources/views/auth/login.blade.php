<x-guest-layout>
    <!-- Session Status -->
    <div class="text-center">
        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Secure Sign In</div>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Sign in</h1>
        <p class="mt-2 text-sm text-slate-600">
            Access the Admin Panel or Client Portal with your account.
        </p>
    </div>

    <x-auth-session-status class="mt-5 text-center" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="text-sm font-semibold text-slate-800">Email</label>
            <div class="relative mt-2">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 4h16v16H4z" opacity=".15"></path>
                        <path d="m22 6-8.5 6a3 3 0 0 1-3 0L2 6"></path>
                        <path d="M4 4h16v16H4z"></path>
                    </svg>
                </div>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="you@example.com"
                    class="block w-full rounded-xl border-slate-200 bg-white/70 py-3 pl-10 pr-3 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-sky-400 focus:ring-4 focus:ring-sky-200/60"
                />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="text-sm font-semibold text-slate-800">Password</label>
            <div class="relative mt-2">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        <rect x="5" y="11" width="14" height="10" rx="2"></rect>
                        <path d="M12 15v2"></path>
                    </svg>
                </div>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Your password"
                    class="block w-full rounded-xl border-slate-200 bg-white/70 py-3 pl-10 pr-3 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-sky-400 focus:ring-4 focus:ring-sky-200/60"
                />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-400"
                />
                Remember me
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-sky-700 hover:text-sky-800" href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif
        </div>

        <button
            type="submit"
            class="mt-2 w-full rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/20 transition hover:bg-slate-800 focus:outline-none focus:ring-4 focus:ring-sky-200"
        >
            Sign in
        </button>
    </form>

    <div class="mt-6 rounded-xl border border-slate-200 bg-white/50 p-4 text-xs text-slate-600">
        <div class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Demo accounts</div>
        <div class="mt-3 space-y-2">
            <div class="flex items-center justify-between gap-4">
                <div class="font-semibold text-slate-700">Admin</div>
                <div class="font-mono text-slate-700">admin@demo.test</div>
            </div>
            <div class="flex items-center justify-between gap-4">
                <div class="font-semibold text-slate-700">Staff</div>
                <div class="font-mono text-slate-700">staff@demo.test</div>
            </div>
            <div class="flex items-center justify-between gap-4">
                <div class="font-semibold text-slate-700">Client</div>
                <div class="font-mono text-slate-700">client@demo.test</div>
            </div>
            <div class="flex items-center justify-between gap-4">
                <div class="font-semibold text-slate-700">Client (Limited)</div>
                <div class="font-mono text-slate-700">limited@demo.test</div>
            </div>
            <div class="pt-2 text-[11px] text-slate-500">
                Password for all demo accounts: <span class="font-mono text-slate-700">password</span>
            </div>
        </div>
    </div>

    @if (config('demo.enabled') && config('demo.auto_login'))
        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900">
            <div class="text-[11px] font-semibold uppercase tracking-wide text-amber-800">Demo mode</div>
            <div class="mt-2 text-sm text-amber-900/90">One-click demo login is enabled:</div>
            <div class="mt-3 flex flex-wrap gap-2">
                <a href="{{ route('demo.login', 'admin') }}" class="rounded-md bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">Admin</a>
                <a href="{{ route('demo.login', 'staff') }}" class="rounded-md bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">Staff</a>
                <a href="{{ route('demo.login', 'client') }}" class="rounded-md bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">Client</a>
                <a href="{{ route('demo.login', 'limited') }}" class="rounded-md border border-amber-300 bg-white px-3 py-2 text-xs font-semibold text-amber-900 hover:bg-amber-100">Limited</a>
            </div>
        </div>
    @endif
</x-guest-layout>
