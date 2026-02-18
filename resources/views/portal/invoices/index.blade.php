@extends('layouts.portal')

@section('title', 'Invoices')
@section('subtitle', 'All invoices are shown in USD')

@section('content')
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Invoice</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Project</th>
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
                                <div class="text-xs font-normal text-slate-500">{{ $invoice->issued_date?->toFormattedDateString() ?: 'N/A' }}</div>
                            </td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $invoice->project?->name ?: 'N/A' }}</td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $invoice->due_date?->toFormattedDateString() ?: 'N/A' }}</td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ \App\Support\Money::formatUsd((int) $invoice->total_cents) }}</td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ ucfirst($invoice->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-5 py-8 text-sm text-slate-600" colspan="5">No invoices yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $invoices->links() }}
    </div>
@endsection

