@extends('layouts.admin')

@section('title', 'New Expense')
@section('subtitle', 'Add an expense to a project')

@section('content')
    <form method="POST" action="{{ route('admin.expenses.store') }}" enctype="multipart/form-data" class="max-w-3xl space-y-6">
        @csrf

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Project</label>
                    <select name="project_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                        <option value="">Select project</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" @selected((string) old('project_id') === (string) $project->id)>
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
                    <input type="date" name="expense_date" value="{{ old('expense_date', now()->toDateString()) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('expense_date')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Amount (USD)</label>
                    <input type="number" step="0.01" min="0" name="amount" value="{{ old('amount', '0.00') }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('amount')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</label>
                    <input type="text" name="description" value="{{ old('description') }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" placeholder="e.g. Stock photos" />
                    @error('description')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="billable" value="1" class="rounded border-slate-300 text-slate-900 focus:ring-slate-300" @checked(old('billable')) />
                        Billable
                    </label>
                </div>

                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Receipt (optional)</label>
                    <input type="file" name="receipt" class="mt-1 block w-full text-sm text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800" />
                    @error('receipt')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                    <div class="mt-1 text-xs text-slate-500">Max 5 MB. PDF/JPG/PNG.</div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.expenses.index') }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancel
            </a>
            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Create Expense
            </button>
        </div>
    </form>
@endsection

