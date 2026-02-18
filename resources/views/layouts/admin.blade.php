<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <title>@yield('title', 'Admin').' | '.config('app.name')</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900">
        <div x-data="{ navOpen: false }" class="min-h-screen lg:flex">
            <div
                class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full border-r border-slate-800 bg-slate-900 text-slate-100 transition-transform lg:static lg:translate-x-0"
                :class="navOpen ? 'translate-x-0' : ''"
            >
                <div class="flex items-center justify-between px-6 py-5">
                    <div class="font-semibold tracking-tight">
                        <div class="text-sm uppercase text-slate-400">Admin</div>
                        <div class="text-lg">{{ config('app.name') }}</div>
                    </div>
                    <button type="button" class="lg:hidden" @click="navOpen = false" aria-label="Close navigation">
                        <span class="text-2xl leading-none">&times;</span>
                    </button>
                </div>

                <nav class="px-3 pb-6">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Dashboard
                    </a>
                    <a
                        href="{{ route('admin.clients.index') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.clients.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Clients
                    </a>
                    <a
                        href="{{ route('admin.projects.index') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.projects.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Projects
                    </a>
                    <a
                        href="{{ route('admin.tasks.board') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.tasks.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Kanban
                    </a>
                    <a
                        href="{{ route('admin.invoices.index') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.invoices.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Invoices
                    </a>
                    <a
                        href="{{ route('admin.proposals.index') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.proposals.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Proposals
                    </a>
                    <a
                        href="{{ route('admin.recurring-invoices.index') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.recurring-invoices.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Recurring
                    </a>
                    <a
                        href="{{ route('admin.time-entries.index') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.time-entries.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Time
                    </a>
                    <a
                        href="{{ route('admin.expenses.index') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.expenses.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Expenses
                    </a>
                    <a
                        href="{{ route('admin.deliverables.index') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.deliverables.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Deliverables
                    </a>
                    <a
                        href="{{ route('admin.tickets.index') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.tickets.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Tickets
                    </a>
                    <a
                        href="{{ route('admin.reports.index') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.reports.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Reports
                    </a>
                    <a
                        href="{{ route('admin.activity.index') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.activity.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Activity
                    </a>
                    <a
                        href="{{ route('admin.settings.edit') }}"
                        class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('admin.settings.*') ? 'bg-slate-800 text-white' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Settings
                    </a>
                </nav>

                <div class="mt-auto border-t border-slate-800 px-6 py-4">
                    <div class="text-xs text-slate-400">Signed in as</div>
                    <div class="text-sm font-medium">{{ request()->user()->name }}</div>
                    <div class="text-xs text-slate-400">{{ request()->user()->email }}</div>

                    <div class="mt-3 flex items-center gap-2">
                        <a
                            href="{{ route('profile.edit') }}"
                            class="inline-flex items-center rounded-md bg-slate-800 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-700"
                        >
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center rounded-md bg-slate-800 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-700"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="flex min-h-screen flex-1 flex-col lg:min-h-0">
                <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/70 backdrop-blur">
                    <div class="flex items-center justify-between px-4 py-4 lg:px-8">
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                class="rounded-md border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50 lg:hidden"
                                @click="navOpen = true"
                            >
                                Menu
                            </button>
                            <div>
                                <div class="text-sm font-semibold text-slate-900">@yield('title', 'Admin')</div>
                                <div class="text-xs text-slate-500">@yield('subtitle')</div>
                            </div>
                        </div>
                        <div class="text-xs text-slate-500">Currency: USD</div>
                    </div>
                </header>

                <main class="flex-1 px-4 py-6 lg:px-8">
                    @include('partials.flash')
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
