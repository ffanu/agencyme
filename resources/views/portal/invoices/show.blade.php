@extends('layouts.portal')

@section('title', 'Invoice')
@section('subtitle', $invoice->number)

@section('content')
    <div class="mb-4 flex items-center justify-end">
        <a href="{{ route('portal.invoices.pdf', $invoice) }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
            Download PDF
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-1">
            <div class="text-sm font-semibold">Summary</div>
            <div class="mt-3 space-y-2 text-sm text-slate-700">
                <div><span class="font-medium text-slate-900">Status:</span> {{ ucfirst($invoice->status) }}</div>
                <div><span class="font-medium text-slate-900">Issued:</span> {{ $invoice->issued_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Due:</span> {{ $invoice->due_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Currency:</span> {{ $invoice->currency_code }}</div>
                @if ($invoice->project)
                    <div><span class="font-medium text-slate-900">Project:</span> {{ $invoice->project->name }}</div>
                @endif
            </div>

            <div class="mt-6 text-sm font-semibold">Notes</div>
            <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $invoice->notes ?: 'N/A' }}</div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
            <div class="border-b border-slate-200 px-5 py-4">
                <div class="font-semibold">Line Items</div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Description</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Qty</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Unit</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($invoice->lines as $line)
                            <tr>
                                <td class="px-5 py-3 text-sm text-slate-900">{{ $line->description }}</td>
                                <td class="px-5 py-3 text-sm text-slate-700">{{ $line->quantity }}</td>
                                <td class="px-5 py-3 text-sm text-slate-700">{{ \App\Support\Money::formatUsd((int) $line->unit_price_cents) }}</td>
                                <td class="px-5 py-3 text-sm text-slate-700">{{ \App\Support\Money::formatUsd((int) $line->line_total_cents) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-white">
                        <tr>
                            <td class="px-5 py-3 text-right text-sm font-semibold text-slate-700" colspan="3">Subtotal</td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ \App\Support\Money::formatUsd((int) $invoice->subtotal_cents) }}</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-right text-sm font-semibold text-slate-700" colspan="3">Tax</td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ \App\Support\Money::formatUsd((int) $invoice->tax_cents) }}</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-right text-sm font-semibold text-slate-900" colspan="3">Total</td>
                            <td class="px-5 py-3 text-sm font-semibold text-slate-900">{{ \App\Support\Money::formatUsd((int) $invoice->total_cents) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
