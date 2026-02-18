@extends('layouts.admin')

@section('title', 'Edit Proposal')
@section('subtitle', $proposal->number)

@section('content')
    @php
        $existingLines =
            old('lines') ?:
            $proposal->lines
                ->map(fn ($l) => [
                    'description' => $l->description,
                    'quantity' => (int) $l->quantity,
                    'unit_price' => number_format(((int) $l->unit_price_cents) / 100, 2, '.', ''),
                ])
                ->values()
                ->all();
    @endphp

    <form method="POST" action="{{ route('admin.proposals.update', $proposal) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-1">
                <div class="text-sm font-semibold">Details</div>

                <div class="mt-4 space-y-4">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Client</label>
                        <select name="client_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" @selected((string) old('client_id', $proposal->client_id) === (string) $client->id)>{{ $client->name }}</option>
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
                                <option value="{{ $project->id }}" @selected((string) old('project_id', $proposal->project_id) === (string) $project->id)>
                                    {{ $project->name }} ({{ $project->client->name }})
                                </option>
                            @endforeach
                        </select>
                        @error('project_id')
                            <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Number</label>
                        <input
                            type="text"
                            name="number"
                            value="{{ old('number', $proposal->number) }}"
                            class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm"
                        />
                        @error('number')
                            <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
                            <select name="status" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                                @foreach (['draft' => 'Draft', 'sent' => 'Sent', 'accepted' => 'Accepted', 'declined' => 'Declined'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status', $proposal->status) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tax (USD)</label>
                            <input type="number" step="0.01" name="tax" value="{{ old('tax', number_format(((int) $proposal->tax_cents) / 100, 2, '.', '')) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Issued Date</label>
                            <input type="date" name="issued_date" value="{{ old('issued_date', optional($proposal->issued_date)->toDateString()) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Valid Until</label>
                            <input type="date" name="valid_until" value="{{ old('valid_until', optional($proposal->valid_until)->toDateString()) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Notes</label>
                        <textarea name="notes" rows="4" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">{{ old('notes', $proposal->notes) }}</textarea>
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
                            <a href="{{ route('admin.proposals.show', $proposal) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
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

