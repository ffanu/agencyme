@extends('layouts.portal')

@section('title', 'Dashboard')
@section('subtitle', 'Overview')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2">
        @if ($canProjects)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-xs uppercase tracking-wide text-slate-500">Projects</div>
                <div class="mt-1 text-2xl font-semibold">{{ $projectCount }}</div>
            </div>
        @endif
        @if ($canInvoices)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-xs uppercase tracking-wide text-slate-500">Invoices</div>
                <div class="mt-1 text-2xl font-semibold">{{ $invoiceCount }}</div>
            </div>
        @endif
    </div>

    @if (! $canProjects && ! $canInvoices)
        <div class="mt-6 rounded-xl border border-slate-200 bg-white p-6 text-sm text-slate-700 shadow-sm">
            <div class="font-semibold text-slate-900">Limited access</div>
            <div class="mt-1 text-slate-600">
                Your portal account does not have access to Projects or Invoices. If you believe this is a mistake, please contact your agency.
            </div>
        </div>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        @if ($canProjects)
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Recent Projects</div>
                    <a href="{{ route('portal.projects.index') }}" class="text-sm font-medium text-slate-700 hover:underline">View all</a>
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
                            @forelse ($projects as $project)
                                <tr>
                                    <td class="px-5 py-3 text-sm font-semibold">
                                        <a href="{{ route('portal.projects.show', $project->id) }}" class="hover:underline">{{ $project->name }}</a>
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
        @endif

        @if ($canInvoices)
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Recent Invoices</div>
                    <a href="{{ route('portal.invoices.index') }}" class="text-sm font-medium text-slate-700 hover:underline">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Invoice</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Due</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Total</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($invoices as $invoice)
                                <tr>
                                    <td class="px-5 py-3 text-sm font-semibold">
                                        <a href="{{ route('portal.invoices.show', $invoice->id) }}" class="hover:underline">{{ $invoice->number }}</a>
                                    </td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ $invoice->due_date?->toFormattedDateString() ?: 'N/A' }}</td>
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
        @endif
    </div>
@endsection
