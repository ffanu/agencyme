<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>{{ config('app.name') }} | Agency CRM</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 text-slate-100">
        <div class="mx-auto max-w-5xl px-4 py-12">
            <div class="rounded-2xl border border-slate-800 bg-slate-900/50 p-8 shadow-xl">
                <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center">
                    <div>
                        <div class="text-xs uppercase tracking-[0.18em] text-slate-400">Agency CRM + Client Portal</div>
                        <h1 class="mt-2 text-3xl font-semibold tracking-tight">{{ config('app.name') }}</h1>
                        <p class="mt-2 max-w-2xl text-slate-300">
                            Single-tenant CRM for agencies: clients, projects, tasks, and invoices. Currency is fixed to USD.
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-200">
                                Open Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-200">
                                Log In
                            </a>
                        @endauth
                    </div>
                </div>

                @if (config('demo.enabled') && config('demo.auto_login'))
                    <div class="mt-6 rounded-xl border border-amber-300/30 bg-amber-400/10 p-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="text-sm font-semibold text-amber-100">Demo Mode</div>
                                <div class="mt-1 text-sm text-slate-200/80">
                                    One-click demo login is enabled. Some actions may be disabled to protect the demo.
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('demo.login', 'admin') }}" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-200">
                                    Login as Admin
                                </a>
                                <a href="{{ route('demo.login', 'staff') }}" class="rounded-md bg-white/90 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white">
                                    Login as Staff
                                </a>
                                <a href="{{ route('demo.login', 'client') }}" class="rounded-md bg-white/90 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white">
                                    Login as Client
                                </a>
                                <a href="{{ route('demo.login', 'limited') }}" class="rounded-md border border-white/25 bg-transparent px-4 py-2 text-sm font-semibold text-white hover:bg-white/10">
                                    Login as Limited
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="mt-8 grid gap-6 lg:grid-cols-3">
                    <div class="rounded-xl border border-slate-800 bg-slate-950/40 p-6">
                        <div class="text-sm font-semibold">Admin Panel</div>
                        <div class="mt-2 text-sm text-slate-300">Clients, projects, tasks, invoices</div>
                        <div class="mt-4 text-xs text-slate-400">Demo Login</div>
                        <div class="mt-2 rounded-lg bg-slate-900 p-4 text-sm">
                            <div><span class="text-slate-400">Email:</span> admin@demo.test</div>
                            <div><span class="text-slate-400">Password:</span> password</div>
                            <div class="mt-2"><span class="text-slate-400">URL:</span> /admin</div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-800 bg-slate-950/40 p-6">
                        <div class="text-sm font-semibold">Staff Account</div>
                        <div class="mt-2 text-sm text-slate-300">Work on tasks and billing</div>
                        <div class="mt-4 text-xs text-slate-400">Demo Login</div>
                        <div class="mt-2 rounded-lg bg-slate-900 p-4 text-sm">
                            <div><span class="text-slate-400">Email:</span> staff@demo.test</div>
                            <div><span class="text-slate-400">Password:</span> password</div>
                            <div class="mt-2"><span class="text-slate-400">URL:</span> /admin</div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-800 bg-slate-950/40 p-6">
                        <div class="text-sm font-semibold">Client Portal</div>
                        <div class="mt-2 text-sm text-slate-300">View projects, tasks, invoices</div>
                        <div class="mt-4 text-xs text-slate-400">Demo Login</div>
                        <div class="mt-2 rounded-lg bg-slate-900 p-4 text-sm">
                            <div><span class="text-slate-400">Email:</span> client@demo.test</div>
                            <div><span class="text-slate-400">Password:</span> password</div>
                            <div class="mt-2"><span class="text-slate-400">URL:</span> /portal</div>
                            <div class="mt-2 text-xs text-slate-400">
                                Limited account: <span class="font-mono text-slate-200">limited@demo.test</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 text-xs text-slate-500">
                    <div>Author: <span class="font-semibold text-slate-300">Harmonika Tech</span></div>
                    Tip: run the app with <span class="font-mono text-slate-300">php artisan serve --host='[::]' --port=3000</span>.
                </div>
            </div>
        </div>
    </body>
</html>
