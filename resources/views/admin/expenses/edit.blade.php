@extends('layouts.admin')

@section('title', 'Edit Expense')
@section('subtitle', $expense->description)

@section('content')
    @php
        $amount = number_format(((int) $expense->amount_cents) / 100, 2, '.', '');
    @endphp

    <form method="POST" action="{{ route('admin.expenses.update', $expense) }}" enctype="multipart/form-data" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Project</label>
                    <select name="project_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" @selected((string) old('project_id', $expense->project_id) === (string) $project->id)>
                                {{ $project->name }} ({{ $project->client->name }})
                            </option>
                        @endforeach
                    </select>
                    @error('project_id')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Expense Date</label>
                    <input type="date" name="expense_date" value="{{ old('expense_date', optional($expense->expense_date)->toDateString()) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('expense_date')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Amount (USD)</label>
                    <input type="number" step="0.01" min="0" name="amount" value="{{ old('amount', $amount) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('amount')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</label>
                    <input type="text" name="description" value="{{ old('description', $expense->description) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('description')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="billable" value="1" class="rounded border-slate-300 text-slate-900 focus:ring-slate-300" @checked(old('billable', (bool) $expense->billable)) />
                        Billable
                    </label>
                </div>

                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Replace Receipt (optional)</label>
                    <input type="file" name="receipt" class="mt-1 block w-full text-sm text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800" />
                    @error('receipt')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                    @if ($expense->receipt_name)
                        <div class="mt-1 text-xs text-slate-500">Current: {{ $expense->receipt_name }}</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.expenses.show', $expense) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancel
            </a>
            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Save Changes
            </button>
        </div>
    </form>
@endsection

