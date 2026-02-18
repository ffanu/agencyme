@extends('layouts.admin')

@section('title', 'Reports')
@section('subtitle', 'Business overview')

@section('content')
    <div class="grid gap-4 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Paid Revenue</div>
            <div class="mt-2 text-2xl font-semibold text-slate-900">{{ \App\Support\Money::formatUsd((int) $paidRevenueCents) }}</div>
            <div class="mt-1 text-xs text-slate-500">All time (paid invoices)</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Outstanding</div>
            <div class="mt-2 text-2xl font-semibold text-slate-900">{{ \App\Support\Money::formatUsd((int) $outstandingCents) }}</div>
            <div class="mt-1 text-xs text-slate-500">Draft + Sent invoices</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Billable Value</div>
            <div class="mt-2 text-2xl font-semibold text-slate-900">{{ \App\Support\Money::formatUsd((int) $billableValueCents) }}</div>
            <div class="mt-1 text-xs text-slate-500">Last 30 days (since {{ $since }})</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Expenses</div>
            <div class="mt-2 text-2xl font-semibold text-slate-900">{{ \App\Support\Money::formatUsd((int) $expenseCents) }}</div>
            <div class="mt-1 text-xs text-slate-500">Last 30 days (since {{ $since }})</div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="text-sm font-semibold">Invoice Aging (Sent)</div>
            <div class="mt-4 grid gap-4 sm:grid-cols-4">
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">0-30</div>
                    <div class="mt-2 text-lg font-semibold text-slate-900">{{ \App\Support\Money::formatUsd((int) $aging['0_30']) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">31-60</div>
                    <div class="mt-2 text-lg font-semibold text-slate-900">{{ \App\Support\Money::formatUsd((int) $aging['31_60']) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">61-90</div>
                    <div class="mt-2 text-lg font-semibold text-slate-900">{{ \App\Support\Money::formatUsd((int) $aging['61_90']) }}</div>
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">90+</div>
                    <div class="mt-2 text-lg font-semibold text-slate-900">{{ \App\Support\Money::formatUsd((int) $aging['90_plus']) }}</div>
                </div>
            </div>
            <div class="mt-3 text-xs text-slate-500">Outstanding balance uses recorded payments.</div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-sm font-semibold">Time Summary</div>
            @php
                $billableHours = $billableMinutes / 60;
                $totalHours = $totalMinutes / 60;
            @endphp
            <div class="mt-3 space-y-2 text-sm text-slate-700">
                <div><span class="font-medium text-slate-900">Billable hours:</span> {{ number_format($billableHours, 2) }}</div>
                <div><span class="font-medium text-slate-900">Total hours:</span> {{ number_format($totalHours, 2) }}</div>
                <div><span class="font-medium text-slate-900">Period:</span> Since {{ $since }}</div>
            </div>
        </div>
    </div>
@endsection

