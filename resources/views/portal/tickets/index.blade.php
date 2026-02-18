@extends('layouts.portal')

@section('title', 'Tickets')
@section('subtitle', 'Contact the agency team')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <div class="text-sm text-slate-600">{{ $tickets->total() }} total</div>
        <a href="{{ route('portal.tickets.create') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
            New Ticket
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Subject</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Project</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Last Reply</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($tickets as $ticket)
                        @php
                            $badge = match ($ticket->status) {
                                'closed' => 'bg-slate-100 text-slate-900',
                                'pending' => 'bg-amber-100 text-amber-900',
                                default => 'bg-emerald-100 text-emerald-900',
                            };
                        @endphp
                        <tr>
                            <td class="px-5 py-3">
                                <div class="text-sm font-semibold text-slate-900">
                                    <a href="{{ route('portal.tickets.show', $ticket) }}" class="hover:underline">{{ $ticket->subject }}</a>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $ticket->project?->name ?: 'N/A' }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $badge }}">
                                    {{ ucfirst($ticket->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $ticket->last_reply_at?->toDayDateTimeString() ?: 'N/A' }}</td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('portal.tickets.show', $ticket) }}" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-5 py-8 text-sm text-slate-600" colspan="5">No tickets yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $tickets->links() }}
    </div>
@endsection

