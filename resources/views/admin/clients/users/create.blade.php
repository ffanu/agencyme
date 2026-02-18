@extends('layouts.admin')

@section('title', 'New Portal User')
@section('subtitle', $client->name)

@section('content')
    <form method="POST" action="{{ route('admin.clients.users.store', $client) }}" class="max-w-3xl space-y-6">
        @csrf

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-sm font-semibold">User Details</div>

            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('name')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('email')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Password</label>
                    <input type="password" name="password" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('password')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                    <div class="mt-1 text-xs text-slate-500">Minimum 8 characters.</div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-sm font-semibold">Portal Permissions</div>
            <div class="mt-1 text-sm text-slate-500">Unchecked permissions will be blocked (403) in the client portal.</div>

            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach ($permissionKeys as $key)
                    @php
                        $checked = old('permissions.'.$key, true);
                    @endphp
                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800">
                        <input type="checkbox" name="permissions[{{ $key }}]" value="1" class="rounded border-slate-300 text-slate-900 focus:ring-slate-300" @checked($checked) />
                        <span class="font-medium">{{ ucfirst($key) }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.clients.show', $client) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancel
            </a>
            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Create User
            </button>
        </div>
    </form>
@endsection

