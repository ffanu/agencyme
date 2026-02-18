@extends('layouts.admin')

@section('title', 'Time Entry')
@section('subtitle', ($timeEntry->work_date?->toFormattedDateString() ?: 'N/A').' • '.$timeEntry->project->name)

@section('content')
    @php
        $hours = ((int) $timeEntry->duration_minutes) / 60;
        $valueCents = (int) round(((int) $timeEntry->duration_minutes) * ((int) $timeEntry->hourly_rate_cents) / 60);
    @endphp

    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div class="text-sm text-slate-600">
            Project:
            <a href="{{ route('admin.projects.show', $timeEntry->project) }}" class="font-medium text-slate-900 hover:underline">{{ $timeEntry->project->name }}</a>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.time-entries.edit', $timeEntry) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Edit
            </a>
            <form method="POST" action="{{ route('admin.time-entries.destroy', $timeEntry) }}" onsubmit="return confirm('Delete this time entry?');">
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
            <div class="text-sm font-semibold">Summary</div>
            <div class="mt-3 space-y-2 text-sm text-slate-700">
                <div><span class="font-medium text-slate-900">User:</span> {{ $timeEntry->user?->name ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Work date:</span> {{ $timeEntry->work_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Hours:</span> {{ number_format($hours, 2) }}</div>
                <div><span class="font-medium text-slate-900">Billable:</span> {{ $timeEntry->billable ? 'Yes' : 'No' }}</div>
                <div><span class="font-medium text-slate-900">Rate:</span> {{ \App\Support\Money::formatUsd((int) $timeEntry->hourly_rate_cents) }} / hr</div>
                <div><span class="font-medium text-slate-900">Value:</span> {{ $timeEntry->billable ? \App\Support\Money::formatUsd($valueCents) : '-' }}</div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="text-sm font-semibold">Details</div>
            <div class="mt-3 space-y-2 text-sm text-slate-700">
                <div><span class="font-medium text-slate-900">Task:</span> {{ $timeEntry->task?->title ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Description:</span></div>
                <div class="whitespace-pre-line text-sm text-slate-700">{{ $timeEntry->description ?: 'N/A' }}</div>
            </div>
        </div>
    </div>
@endsection

