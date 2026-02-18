@extends('layouts.admin')

@section('title', 'Edit Portal User')
@section('subtitle', $client->name)

@section('content')
    @php
        $perms = is_array($user->portal_permissions) ? $user->portal_permissions : [];
    @endphp

    <form method="POST" action="{{ route('admin.clients.users.update', [$client, $user]) }}" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-sm font-semibold">User Details</div>

            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('name')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('email')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">New Password (optional)</label>
                    <input type="password" name="password" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('password')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                    <div class="mt-1 text-xs text-slate-500">Leave blank to keep the current password.</div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-sm font-semibold">Portal Permissions</div>
            <div class="mt-1 text-sm text-slate-500">Unchecked permissions will be blocked (403) in the client portal.</div>

            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach ($permissionKeys as $key)
                    @php
                        $checked = old('permissions.'.$key, array_key_exists($key, $perms) ? (bool) $perms[$key] : true);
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
                Save Changes
            </button>
        </div>
    </form>
@endsection

