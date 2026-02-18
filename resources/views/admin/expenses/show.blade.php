@extends('layouts.admin')

@section('title', 'Expense')
@section('subtitle', $expense->description)

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div class="text-sm text-slate-600">
            Project:
            <a href="{{ route('admin.projects.show', $expense->project) }}" class="font-medium text-slate-900 hover:underline">{{ $expense->project->name }}</a>
        </div>

        <div class="flex items-center gap-2">
            @if ($expense->receipt_path)
                <a href="{{ route('admin.expenses.receipt', $expense) }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                    Download Receipt
                </a>
            @endif

            <a href="{{ route('admin.expenses.edit', $expense) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Edit
            </a>
            <form method="POST" action="{{ route('admin.expenses.destroy', $expense) }}" onsubmit="return confirm('Delete this expense?');">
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
                <div><span class="font-medium text-slate-900">Date:</span> {{ $expense->expense_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Amount:</span> {{ \App\Support\Money::formatUsd((int) $expense->amount_cents) }}</div>
                <div><span class="font-medium text-slate-900">Billable:</span> {{ $expense->billable ? 'Yes' : 'No' }}</div>
                <div><span class="font-medium text-slate-900">Created by:</span> {{ $expense->createdBy?->name ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Receipt:</span> {{ $expense->receipt_name ?: 'N/A' }}</div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="text-sm font-semibold">Description</div>
            <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $expense->description }}</div>
        </div>
    </div>
@endsection

