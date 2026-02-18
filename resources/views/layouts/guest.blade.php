<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <title>{{ config('app.name', 'Laravel') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gradient-to-b from-sky-50 via-white to-slate-100 text-slate-900 antialiased">
        <div class="relative min-h-screen overflow-hidden">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0">
                <div class="absolute -top-32 left-1/2 h-72 w-[42rem] -translate-x-1/2 rounded-full bg-gradient-to-r from-sky-200 to-cyan-100 opacity-70 blur-3xl"></div>
                <div class="absolute top-1/2 -left-48 h-80 w-80 -translate-y-1/2 rounded-full bg-sky-200/60 blur-3xl"></div>
                <div class="absolute bottom-[-10rem] right-[-8rem] h-96 w-96 rounded-full bg-cyan-200/60 blur-3xl"></div>
            </div>

            <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10">
                <a href="/" class="flex items-center gap-3 rounded-xl px-3 py-2 transition hover:bg-white/60">
                    <x-application-logo class="h-9 w-9 text-slate-900" />
                    <span class="text-base font-semibold tracking-tight">{{ config('app.name') }}</span>
                </a>

                <div class="mt-8 w-full sm:max-w-sm">
                    <div class="rounded-2xl border border-white/60 bg-white/70 p-8 shadow-[0_30px_70px_rgba(15,23,42,0.12)] backdrop-blur-xl">
                        {{ $slot }}
                    </div>

                    <div class="mt-5 text-center text-xs text-slate-500">
                        © {{ now()->year }} {{ config('app.name') }}. All rights reserved.
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
