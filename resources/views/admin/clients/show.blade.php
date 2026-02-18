@extends('layouts.admin')

@section('title', 'Client')
@section('subtitle', $client->name)

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div>
            <div class="text-xl font-semibold">{{ $client->name }}</div>
            <div class="text-sm text-slate-500">Status: {{ ucfirst($client->status) }}</div>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('admin.clients.edit', $client) }}"
                class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
            >
                Edit
            </a>
            <form method="POST" action="{{ route('admin.clients.destroy', $client) }}" onsubmit="return confirm('Delete this client? This will remove their projects and invoices too.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-md border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-800 hover:bg-rose-100">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-1">
            <div class="text-sm font-semibold">Contact</div>
            <div class="mt-3 space-y-2 text-sm text-slate-700">
                <div><span class="font-medium text-slate-900">Name:</span> {{ $client->contact_name ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Email:</span> {{ $client->contact_email ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Phone:</span> {{ $client->contact_phone ?: 'N/A' }}</div>
            </div>

            <div class="mt-6 text-sm font-semibold">Address</div>
            <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $client->address ?: 'N/A' }}</div>

            <div class="mt-6 text-sm font-semibold">Notes</div>
            <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $client->notes ?: 'N/A' }}</div>
        </div>

        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Portal Users</div>
                    <a href="{{ route('admin.clients.users.create', $client) }}" class="text-sm font-semibold text-slate-700 hover:underline">New User</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Name</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Email</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Permissions</th>
                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($client->users as $user)
                                @php
                                    $perms = is_array($user->portal_permissions) ? $user->portal_permissions : null;
                                    $enabled = $perms ? collect($perms)->filter()->keys()->map(fn ($k) => ucfirst((string) $k))->values() : collect(['All']);
                                @endphp
                                <tr>
                                    <td class="px-5 py-3 text-sm font-medium text-slate-900">{{ $user->name }}</td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ $user->email }}</td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ $enabled->implode(', ') }}</td>
                                    <td class="px-5 py-3 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('admin.clients.users.edit', [$client, $user]) }}"
                                                class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                                            >
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.clients.users.destroy', [$client, $user]) }}" onsubmit="return confirm('Delete this portal user?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md border border-rose-300 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-800 hover:bg-rose-100">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-5 py-6 text-sm text-slate-600" colspan="4">No portal users yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-5 py-4 text-xs text-slate-500">
                    Portal URL: <span class="font-mono text-slate-700">/portal</span>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Projects</div>
                    <a href="{{ route('admin.projects.create') }}" class="text-sm font-semibold text-slate-700 hover:underline">New Project</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Project</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Due</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($client->projects as $project)
                                <tr>
                                    <td class="px-5 py-3 text-sm font-medium">
                                        <a href="{{ route('admin.projects.show', $project) }}" class="hover:underline">{{ $project->name }}</a>
                                    </td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ $project->due_date?->toFormattedDateString() ?: 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-5 py-6 text-sm text-slate-600" colspan="3">No projects yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Invoices</div>
                    <a href="{{ route('admin.invoices.create') }}" class="text-sm font-semibold text-slate-700 hover:underline">New Invoice</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Invoice</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Issued</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Total</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($client->invoices as $invoice)
                                <tr>
                                    <td class="px-5 py-3 text-sm font-medium">
                                        <a href="{{ route('admin.invoices.show', $invoice) }}" class="hover:underline">{{ $invoice->number }}</a>
                                    </td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ $invoice->issued_date?->toFormattedDateString() ?: 'N/A' }}</td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ \App\Support\Money::formatUsd((int) $invoice->total_cents) }}</td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ ucfirst($invoice->status) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-5 py-6 text-sm text-slate-600" colspan="4">No invoices yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
