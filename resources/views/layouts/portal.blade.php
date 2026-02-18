<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <title>@yield('title', 'Client Portal').' | '.config('app.name')</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white text-slate-900">
        <div class="border-b border-slate-200 bg-slate-50">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
                <div>
                    <div class="text-xs uppercase tracking-wide text-slate-500">Client Portal</div>
                    <div class="text-base font-semibold">{{ config('app.name') }}</div>
                </div>

                <nav class="flex items-center gap-2">
                    <a
                        href="{{ route('portal.dashboard') }}"
                        class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('portal.dashboard') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-200' }}"
                    >
                        Dashboard
                    </a>
                    @if (request()->user()->portalCan('projects'))
                        <a
                            href="{{ route('portal.projects.index') }}"
                            class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('portal.projects.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-200' }}"
                        >
                            Projects
                        </a>
                    @endif
                    @if (request()->user()->portalCan('invoices'))
                        <a
                            href="{{ route('portal.invoices.index') }}"
                            class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('portal.invoices.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-200' }}"
                        >
                            Invoices
                        </a>
                    @endif
                    @if (request()->user()->portalCan('proposals'))
                        <a
                            href="{{ route('portal.proposals.index') }}"
                            class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('portal.proposals.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-200' }}"
                        >
                            Proposals
                        </a>
                    @endif
                    @if (request()->user()->portalCan('tickets'))
                        <a
                            href="{{ route('portal.tickets.index') }}"
                            class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('portal.tickets.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-200' }}"
                        >
                            Tickets
                        </a>
                    @endif
                </nav>

                <div class="flex items-center gap-2">
                    <div class="hidden text-right sm:block">
                        <div class="text-sm font-medium">{{ request()->user()->name }}</div>
                        <div class="text-xs text-slate-500">{{ request()->user()->email }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100"
                        >
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <main class="mx-auto max-w-6xl px-4 py-6">
            @include('partials.flash')
            <div class="mb-5">
                <div class="text-lg font-semibold">@yield('title', 'Client Portal')</div>
                <div class="text-sm text-slate-500">@yield('subtitle')</div>
            </div>
            @yield('content')
        </main>
    </body>
</html>
