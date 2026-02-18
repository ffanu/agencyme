@extends('layouts.admin')

@section('title', 'Edit Recurring Template')
@section('subtitle', $recurringInvoice->title)

@section('content')
    @php
        $existingLines =
            old('lines') ?:
            $recurringInvoice->lines
                ->map(fn ($l) => [
                    'description' => $l->description,
                    'quantity' => (int) $l->quantity,
                    'unit_price' => number_format(((int) $l->unit_price_cents) / 100, 2, '.', ''),
                ])
                ->values()
                ->all();
    @endphp

    <form method="POST" action="{{ route('admin.recurring-invoices.update', $recurringInvoice) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-1">
                <div class="text-sm font-semibold">Template Details</div>

                <div class="mt-4 space-y-4">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Client</label>
                        <select name="client_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" @selected((string) old('client_id', $recurringInvoice->client_id) === (string) $client->id)>{{ $client->name }}</option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Project (optional)</label>
                        <select name="project_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                            <option value="">No project</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" @selected((string) old('project_id', $recurringInvoice->project_id) === (string) $project->id)>
                                    {{ $project->name }} ({{ $project->client->name }})
                                </option>
                            @endforeach
                        </select>
                        @error('project_id')
                            <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Title</label>
                        <input
                            type="text"
                            name="title"
                            value="{{ old('title', $recurringInvoice->title) }}"
                            class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm"
                        />
                        @error('title')
                            <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
                            <select name="status" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                                <option value="active" @selected(old('status', $recurringInvoice->status) === 'active')>Active</option>
                                <option value="paused" @selected(old('status', $recurringInvoice->status) === 'paused')>Paused</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tax (USD)</label>
                            <input type="number" step="0.01" name="tax" value="{{ old('tax', number_format(((int) $recurringInvoice->tax_cents) / 100, 2, '.', '')) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Interval</label>
                            <div class="mt-1 grid grid-cols-2 gap-2">
                                <input type="number" min="1" max="12" name="interval_count" value="{{ old('interval_count', $recurringInvoice->interval_count) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                                <select name="interval_unit" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                                    <option value="week" @selected(old('interval_unit', $recurringInvoice->interval_unit) === 'week')>Week</option>
                                    <option value="month" @selected(old('interval_unit', $recurringInvoice->interval_unit) === 'month')>Month</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Due Days</label>
                            <input type="number" min="0" max="365" name="due_days" value="{{ old('due_days', $recurringInvoice->due_days) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Next Run Date</label>
                        <input type="date" name="next_run_date" value="{{ old('next_run_date', optional($recurringInvoice->next_run_date)->toDateString()) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    </div>

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Notes</label>
                        <textarea name="notes" rows="4" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">{{ old('notes', $recurringInvoice->notes) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2" x-data="{ lines: @json($existingLines) }">
                <div class="border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Line Items</div>
                    <div class="text-sm text-slate-500">All amounts are in USD.</div>
                </div>

                <div class="p-5">
                    <div class="space-y-3">
                        <template x-for="(line, idx) in lines" :key="idx">
                            <div class="grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-4 md:grid-cols-12">
                                <div class="md:col-span-7">
                                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</label>
                                    <input
                                        type="text"
                                        class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm"
                                        x-model="line.description"
                                        :name="`lines[${idx}][description]`"
                                    />
                                </div>
                                <div class="md:col-span-2">
                                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Qty</label>
                                    <input
                                        type="number"
                                        min="1"
                                        class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm"
                                        x-model="line.quantity"
                                        :name="`lines[${idx}][quantity]`"
                                    />
                                </div>
                                <div class="md:col-span-3">
                                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Unit Price</label>
                                    <div class="mt-1 flex gap-2">
                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm"
                                            x-model="line.unit_price"
                                            :name="`lines[${idx}][unit_price]`"
                                        />
                                        <button
                                            type="button"
                                            class="rounded-md border border-rose-300 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-800 hover:bg-rose-100"
                                            @click="lines.splice(idx, 1)"
                                            x-show="lines.length > 1"
                                        >
                                            Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-2">
                        <button
                            type="button"
                            class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                            @click="lines.push({ description: '', quantity: 1, unit_price: '0.00' })"
                        >
                            Add Line
                        </button>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.recurring-invoices.show', $recurringInvoice) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                Cancel
                            </a>
                            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                                Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

