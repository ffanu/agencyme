@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Agency overview')

@section('content')
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-xs uppercase tracking-wide text-slate-500">Clients</div>
            <div class="mt-1 text-2xl font-semibold">{{ $clientCount }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-xs uppercase tracking-wide text-slate-500">Active Projects</div>
            <div class="mt-1 text-2xl font-semibold">{{ $activeProjectCount }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-xs uppercase tracking-wide text-slate-500">Open Invoices</div>
            <div class="mt-1 text-2xl font-semibold">{{ $openInvoiceCount }}</div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div class="font-semibold">Recent Projects</div>
                <a href="{{ route('admin.projects.index') }}" class="text-sm font-medium text-slate-700 hover:underline">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Project</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Client</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($recentProjects as $project)
                            <tr>
                                <td class="px-5 py-3 text-sm font-medium">
                                    <a class="text-slate-900 hover:underline" href="{{ route('admin.projects.show', $project) }}">
                                        {{ $project->name }}
                                    </a>
                                </td>
                                <td class="px-5 py-3 text-sm text-slate-700">{{ $project->client?->name }}</td>
                                <td class="px-5 py-3 text-sm text-slate-700">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</td>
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
                <div class="font-semibold">Recent Invoices</div>
                <a href="{{ route('admin.invoices.index') }}" class="text-sm font-medium text-slate-700 hover:underline">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Invoice</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Client</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Total</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($recentInvoices as $invoice)
                            <tr>
                                <td class="px-5 py-3 text-sm font-medium">
                                    <a class="text-slate-900 hover:underline" href="{{ route('admin.invoices.show', $invoice) }}">
                                        {{ $invoice->number }}
                                    </a>
                                </td>
                                <td class="px-5 py-3 text-sm text-slate-700">{{ $invoice->client?->name }}</td>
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
@endsection

