@extends('layouts.admin')

@section('title', 'Edit Invoice')
@section('subtitle', $invoice->number)

@section('content')
    @php
        $initialLines = old('lines');
        if ($initialLines === null) {
            $initialLines = $invoice->lines->map(fn ($l) => [
                'description' => $l->description,
                'quantity' => $l->quantity,
                'unit_price' => number_format(((int) $l->unit_price_cents) / 100, 2, '.', ''),
            ])->toArray();
        }
    @endphp

    <div class="max-w-4xl">
        <form method="POST" action="{{ route('admin.invoices.update', $invoice) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="text-sm font-semibold text-slate-800" for="client_id">Client</label>
                        <select
                            id="client_id"
                            name="client_id"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                            required
                        >
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" @selected((string) old('client_id', $invoice->client_id) === (string) $client->id)>{{ $client->name }}</option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-sm font-semibold text-slate-800" for="project_id">Project (optional)</label>
                        <select
                            id="project_id"
                            name="project_id"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        >
                            <option value="">No project</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" @selected((string) old('project_id', $invoice->project_id) === (string) $project->id)>
                                    {{ $project->name }} ({{ $project->client?->name }})
                                </option>
                            @endforeach
                        </select>
                        @error('project_id')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-800" for="number">Invoice Number</label>
                        <input
                            id="number"
                            name="number"
                            type="text"
                            value="{{ old('number', $invoice->number) }}"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                            required
                        />
                        @error('number')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-800" for="status">Status</label>
                        <select
                            id="status"
                            name="status"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                            required
                        >
                            @php($status = old('status', $invoice->status))
                            <option value="draft" @selected($status === 'draft')>Draft</option>
                            <option value="sent" @selected($status === 'sent')>Sent</option>
                            <option value="paid" @selected($status === 'paid')>Paid</option>
                        </select>
                        @error('status')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-800" for="issued_date">Issued Date</label>
                        <input
                            id="issued_date"
                            name="issued_date"
                            type="date"
                            value="{{ old('issued_date', optional($invoice->issued_date)->toDateString()) }}"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        />
                        @error('issued_date')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-800" for="due_date">Due Date</label>
                        <input
                            id="due_date"
                            name="due_date"
                            type="date"
                            value="{{ old('due_date', optional($invoice->due_date)->toDateString()) }}"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        />
                        @error('due_date')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div
                class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
                x-data="{
                    lines: @js($initialLines)
                }"
            >
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm font-semibold">Line Items</div>
                        <div class="text-sm text-slate-500">All amounts are in USD.</div>
                    </div>
                    <button
                        type="button"
                        class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                        @click="lines.push({ description: '', quantity: 1, unit_price: 0 })"
                    >
                        Add Line
                    </button>
                </div>

                @error('lines')
                    <div class="mt-3 text-sm text-rose-700">{{ $message }}</div>
                @enderror

                <div class="mt-4 space-y-3">
                    <template x-for="(line, i) in lines" :key="i">
                        <div class="grid gap-3 rounded-lg border border-slate-200 p-4 sm:grid-cols-12">
                            <div class="sm:col-span-6">
                                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</label>
                                <input
                                    type="text"
                                    class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                                    x-model="line.description"
                                    :name="`lines[${i}][description]`"
                                    required
                                />
                            </div>

                            <div class="sm:col-span-2">
                                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Qty</label>
                                <input
                                    type="number"
                                    min="1"
                                    step="1"
                                    class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                                    x-model="line.quantity"
                                    :name="`lines[${i}][quantity]`"
                                    required
                                />
                            </div>

                            <div class="sm:col-span-3">
                                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Unit Price</label>
                                <input
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                                    x-model="line.unit_price"
                                    :name="`lines[${i}][unit_price]`"
                                    required
                                />
                            </div>

                            <div class="sm:col-span-1 sm:flex sm:items-end">
                                <button
                                    type="button"
                                    class="mt-6 w-full rounded-md border border-rose-300 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-800 hover:bg-rose-100"
                                    @click="lines.splice(i, 1)"
                                    :disabled="lines.length <= 1"
                                >
                                    X
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold text-slate-800" for="tax">Tax (USD)</label>
                        <input
                            id="tax"
                            name="tax"
                            type="number"
                            min="0"
                            step="0.01"
                            value="{{ old('tax', number_format(((int) $invoice->tax_cents) / 100, 2, '.', '')) }}"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        />
                        @error('tax')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-sm font-semibold text-slate-800" for="notes">Notes</label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="4"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        >{{ old('notes', $invoice->notes) }}</textarea>
                        @error('notes')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                    Save Invoice
                </button>
                <a href="{{ route('admin.invoices.show', $invoice) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection

