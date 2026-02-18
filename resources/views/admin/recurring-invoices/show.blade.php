@extends('layouts.admin')

@section('title', 'Recurring Template')
@section('subtitle', $recurringInvoice->title)

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div>
            <div class="text-xl font-semibold">{{ $recurringInvoice->title }}</div>
            <div class="text-sm text-slate-500">
                Client:
                <a href="{{ route('admin.clients.show', $recurringInvoice->client) }}" class="font-medium text-slate-700 hover:underline">{{ $recurringInvoice->client->name }}</a>
                @if ($recurringInvoice->project)
                    <span class="mx-2 text-slate-300">|</span>
                    Project:
                    <a href="{{ route('admin.projects.show', $recurringInvoice->project) }}" class="font-medium text-slate-700 hover:underline">{{ $recurringInvoice->project->name }}</a>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="POST" action="{{ route('admin.recurring-invoices.runNow', $recurringInvoice) }}">
                @csrf
                <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                    Run Now
                </button>
            </form>

            <a href="{{ route('admin.recurring-invoices.edit', $recurringInvoice) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Edit
            </a>

            <form method="POST" action="{{ route('admin.recurring-invoices.destroy', $recurringInvoice) }}" onsubmit="return confirm('Delete this recurring invoice template?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-md border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-800 hover:bg-rose-100">
                    Delete
                </button>
            </form>
        </div>
    </div>

    @php
        $subtotalCents = (int) $recurringInvoice->lines->sum('line_total_cents');
        $taxCents = (int) $recurringInvoice->tax_cents;
        $totalCents = $subtotalCents + $taxCents;
        $badge = $recurringInvoice->status === 'active' ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-900';
    @endphp

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-1">
            <div class="text-sm font-semibold">Summary</div>
            <div class="mt-3 space-y-2 text-sm text-slate-700">
                <div>
                    <span class="font-medium text-slate-900">Status:</span>
                    <span class="ml-1 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $badge }}">{{ ucfirst($recurringInvoice->status) }}</span>
                </div>
                <div><span class="font-medium text-slate-900">Interval:</span> Every {{ $recurringInvoice->interval_count }} {{ $recurringInvoice->interval_unit }}(s)</div>
                <div><span class="font-medium text-slate-900">Next run:</span> {{ $recurringInvoice->next_run_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Last run:</span> {{ $recurringInvoice->last_run_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Due days:</span> {{ $recurringInvoice->due_days }}</div>
                <div><span class="font-medium text-slate-900">Currency:</span> {{ $recurringInvoice->currency_code }}</div>
                <div><span class="font-medium text-slate-900">Template total:</span> {{ \App\Support\Money::formatUsd($totalCents) }}</div>
            </div>

            <div class="mt-6 text-sm font-semibold">Notes</div>
            <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $recurringInvoice->notes ?: 'N/A' }}</div>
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
                        @foreach ($recurringInvoice->lines as $line)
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
                            <td class="px-5 py-3 text-sm text-slate-700">{{ \App\Support\Money::formatUsd($subtotalCents) }}</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-right text-sm font-semibold text-slate-700" colspan="3">Tax</td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ \App\Support\Money::formatUsd($taxCents) }}</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-right text-sm font-semibold text-slate-900" colspan="3">Total</td>
                            <td class="px-5 py-3 text-sm font-semibold text-slate-900">{{ \App\Support\Money::formatUsd($totalCents) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection

