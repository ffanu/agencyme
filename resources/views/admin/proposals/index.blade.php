@extends('layouts.admin')

@section('title', 'Proposals')
@section('subtitle', 'Create and manage proposals')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <div class="text-sm text-slate-600">{{ $proposals->total() }} total</div>
        <a href="{{ route('admin.proposals.create') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
            New Proposal
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Proposal</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Client</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Total</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Valid Until</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($proposals as $proposal)
                        @php
                            $status = (string) $proposal->status;
                            $badge = match ($status) {
                                'accepted' => 'bg-emerald-100 text-emerald-900',
                                'declined' => 'bg-rose-100 text-rose-900',
                                'sent' => 'bg-sky-100 text-sky-900',
                                default => 'bg-slate-100 text-slate-900',
                            };
                        @endphp
                        <tr>
                            <td class="px-5 py-3">
                                <div class="text-sm font-semibold text-slate-900">
                                    <a href="{{ route('admin.proposals.show', $proposal) }}" class="hover:underline">{{ $proposal->number }}</a>
                                </div>
                                <div class="text-xs text-slate-500">
                                    Issued: {{ $proposal->issued_date?->toFormattedDateString() ?: 'N/A' }}
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                <div class="text-sm text-slate-900">
                                    <a href="{{ route('admin.clients.show', $proposal->client) }}" class="font-medium hover:underline">{{ $proposal->client->name }}</a>
                                </div>
                                @if ($proposal->project)
                                    <div class="text-xs text-slate-500">{{ $proposal->project->name }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $badge }}">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ \App\Support\Money::formatUsd((int) $proposal->total_cents) }}</td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $proposal->valid_until?->toFormattedDateString() ?: 'N/A' }}</td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.proposals.show', $proposal) }}" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                        View
                                    </a>
                                    <a href="{{ route('admin.proposals.edit', $proposal) }}" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.proposals.destroy', $proposal) }}" onsubmit="return confirm('Delete this proposal?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-rose-300 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-800 hover:bg-rose-100">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-5 py-8 text-sm text-slate-600" colspan="6">No proposals yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $proposals->links() }}
    </div>
@endsection

