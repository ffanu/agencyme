@extends('layouts.admin')

@section('title', 'Invoice')
@section('subtitle', $invoice->number)

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div>
            <div class="text-xl font-semibold">{{ $invoice->number }}</div>
            <div class="text-sm text-slate-500">
                Client:
                <a href="{{ route('admin.clients.show', $invoice->client) }}" class="font-medium text-slate-700 hover:underline">{{ $invoice->client->name }}</a>
                @if ($invoice->project)
                    <span class="mx-2 text-slate-300">|</span>
                    Project:
                    <a href="{{ route('admin.projects.show', $invoice->project) }}" class="font-medium text-slate-700 hover:underline">{{ $invoice->project->name }}</a>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('admin.invoices.pdf', $invoice) }}"
                class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
            >
                Download PDF
            </a>

            @if ($invoice->status !== 'sent' && $invoice->status !== 'paid')
                <form method="POST" action="{{ route('admin.invoices.markSent', $invoice) }}">
                    @csrf
                    <button type="submit" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Mark Sent
                    </button>
                </form>
            @endif

            @if ($invoice->status !== 'paid')
                <form method="POST" action="{{ route('admin.invoices.markPaid', $invoice) }}">
                    @csrf
                    <button type="submit" class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                        Mark Paid
                    </button>
                </form>
            @endif

            <a
                href="{{ route('admin.invoices.edit', $invoice) }}"
                class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
            >
                Edit
            </a>
            <form method="POST" action="{{ route('admin.invoices.destroy', $invoice) }}" onsubmit="return confirm('Delete this invoice?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-md border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-800 hover:bg-rose-100">
                    Delete
                </button>
            </form>
        </div>
    </div>

    @php
        $paidCents = (int) $invoice->payments->sum('amount_cents');
        $balanceCents = max(((int) $invoice->total_cents) - $paidCents, 0);
    @endphp

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-1">
            <div class="text-sm font-semibold">Summary</div>
            <div class="mt-3 space-y-2 text-sm text-slate-700">
                <div><span class="font-medium text-slate-900">Status:</span> {{ ucfirst($invoice->status) }}</div>
                <div><span class="font-medium text-slate-900">Issued:</span> {{ $invoice->issued_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Due:</span> {{ $invoice->due_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Currency:</span> {{ $invoice->currency_code }}</div>
                <div><span class="font-medium text-slate-900">Paid:</span> {{ \App\Support\Money::formatUsd($paidCents) }}</div>
                <div><span class="font-medium text-slate-900">Balance:</span> {{ \App\Support\Money::formatUsd($balanceCents) }}</div>
                @if ($invoice->sent_at)
                    <div><span class="font-medium text-slate-900">Sent:</span> {{ $invoice->sent_at->toDayDateTimeString() }}</div>
                @endif
                @if ($invoice->paid_at)
                    <div><span class="font-medium text-slate-900">Paid:</span> {{ $invoice->paid_at->toDayDateTimeString() }}</div>
                @endif
            </div>

            <div class="mt-6 text-sm font-semibold">Notes</div>
            <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $invoice->notes ?: 'N/A' }}</div>
        </div>

        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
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

            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Payments</div>
                    <div class="text-sm text-slate-500">Record manual payments (USD).</div>
                </div>

                <div class="p-5">
                    <form method="POST" action="{{ route('admin.invoices.payments.store', $invoice) }}" class="mb-4 grid gap-3 md:grid-cols-5">
                        @csrf
                        <div class="md:col-span-2">
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Amount</label>
                            <input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount') }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                            @error('amount')
                                <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Paid Date</label>
                            <input type="date" name="paid_date" value="{{ old('paid_date', now()->toDateString()) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                            @error('paid_date')
                                <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Method</label>
                            <input type="text" name="method" value="{{ old('method', 'manual') }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Reference</label>
                            <input type="text" name="reference" value="{{ old('reference') }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                        </div>
                        <div class="md:col-span-5">
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Notes (optional)</label>
                            <input type="text" name="notes" value="{{ old('notes') }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                        </div>
                        <div class="md:col-span-5">
                            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                                Add Payment
                            </button>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Date</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Amount</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Method</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Reference</th>
                                    <th class="px-4 py-2 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @forelse ($invoice->payments as $payment)
                                    <tr>
                                        <td class="px-4 py-2 text-sm text-slate-700">{{ $payment->paid_date?->toFormattedDateString() ?: 'N/A' }}</td>
                                        <td class="px-4 py-2 text-sm text-slate-700">{{ \App\Support\Money::formatUsd((int) $payment->amount_cents) }}</td>
                                        <td class="px-4 py-2 text-sm text-slate-700">{{ $payment->method }}</td>
                                        <td class="px-4 py-2 text-sm text-slate-700">{{ $payment->reference ?: '-' }}</td>
                                        <td class="px-4 py-2 text-right">
                                            <form method="POST" action="{{ route('admin.invoices.payments.destroy', [$invoice, $payment]) }}" onsubmit="return confirm('Delete this payment?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="px-4 py-6 text-sm text-slate-600" colspan="5">No payments yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @include('partials.comments', [
                'commentableType' => 'invoice',
                'commentableId' => $invoice->id,
                'comments' => $invoice->comments,
            ])
        </div>
    </div>
@endsection
