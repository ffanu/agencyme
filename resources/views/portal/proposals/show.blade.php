@extends('layouts.portal')

@section('title', 'Proposal')
@section('subtitle', $proposal->number)

@section('content')
    @php
        $status = (string) $proposal->status;
        $badge = match ($status) {
            'accepted' => 'bg-emerald-100 text-emerald-900',
            'declined' => 'bg-rose-100 text-rose-900',
            'sent' => 'bg-sky-100 text-sky-900',
            default => 'bg-slate-100 text-slate-900',
        };
    @endphp

    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div class="text-sm text-slate-600">
            @if ($proposal->project)
                Project: <span class="font-medium text-slate-900">{{ $proposal->project->name }}</span>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('portal.proposals.pdf', $proposal) }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Download PDF
            </a>
            @if ($proposal->status === 'sent' && ! $proposal->accepted_at && ! $proposal->declined_at)
                <form method="POST" action="{{ route('portal.proposals.accept', $proposal) }}">
                    @csrf
                    <button type="submit" class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                        Accept
                    </button>
                </form>
                <form method="POST" action="{{ route('portal.proposals.decline', $proposal) }}" onsubmit="return confirm('Decline this proposal?');">
                    @csrf
                    <button type="submit" class="rounded-md border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-800 hover:bg-rose-100">
                        Decline
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-1">
            <div class="text-sm font-semibold">Summary</div>
            <div class="mt-3 space-y-2 text-sm text-slate-700">
                <div>
                    <span class="font-medium text-slate-900">Status:</span>
                    <span class="ml-1 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $badge }}">
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </span>
                </div>
                <div><span class="font-medium text-slate-900">Issued:</span> {{ $proposal->issued_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Valid until:</span> {{ $proposal->valid_until?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Total:</span> {{ \App\Support\Money::formatUsd((int) $proposal->total_cents) }}</div>
                @if ($proposal->accepted_at)
                    <div><span class="font-medium text-slate-900">Accepted:</span> {{ $proposal->accepted_at->toDayDateTimeString() }}</div>
                @endif
                @if ($proposal->declined_at)
                    <div><span class="font-medium text-slate-900">Declined:</span> {{ $proposal->declined_at->toDayDateTimeString() }}</div>
                @endif
            </div>

            <div class="mt-6 text-sm font-semibold">Notes</div>
            <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $proposal->notes ?: 'N/A' }}</div>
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
                        @foreach ($proposal->lines as $line)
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
                            <td class="px-5 py-3 text-sm text-slate-700">{{ \App\Support\Money::formatUsd((int) $proposal->subtotal_cents) }}</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-right text-sm font-semibold text-slate-700" colspan="3">Tax</td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ \App\Support\Money::formatUsd((int) $proposal->tax_cents) }}</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-3 text-right text-sm font-semibold text-slate-900" colspan="3">Total</td>
                            <td class="px-5 py-3 text-sm font-semibold text-slate-900">{{ \App\Support\Money::formatUsd((int) $proposal->total_cents) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
