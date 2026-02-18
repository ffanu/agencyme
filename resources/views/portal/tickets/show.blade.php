@extends('layouts.portal')

@section('title', 'Ticket')
@section('subtitle', $ticket->subject)

@section('content')
    @php
        $statusBadge = match ($ticket->status) {
            'closed' => 'bg-slate-100 text-slate-900',
            'pending' => 'bg-amber-100 text-amber-900',
            default => 'bg-emerald-100 text-emerald-900',
        };
        $priorityLabel = match ((int) $ticket->priority) {
            3 => 'High',
            2 => 'Medium',
            default => 'Low',
        };
        $messages = $ticket->messages->sortBy('id');
    @endphp

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-1">
            <div class="text-sm font-semibold">Overview</div>
            <div class="mt-3 space-y-2 text-sm text-slate-700">
                <div>
                    <span class="font-medium text-slate-900">Status:</span>
                    <span class="ml-1 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $statusBadge }}">{{ ucfirst($ticket->status) }}</span>
                </div>
                <div><span class="font-medium text-slate-900">Priority:</span> {{ $priorityLabel }}</div>
                <div><span class="font-medium text-slate-900">Project:</span> {{ $ticket->project?->name ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Last reply:</span> {{ $ticket->last_reply_at?->toDayDateTimeString() ?: 'N/A' }}</div>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Conversation</div>
                </div>

                <div class="space-y-4 p-5">
                    @forelse ($messages as $message)
                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="text-sm font-semibold text-slate-900">{{ $message->user?->name ?: 'System' }}</div>
                                <div class="text-xs text-slate-500">{{ $message->created_at?->toDayDateTimeString() }}</div>
                            </div>
                            <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $message->message }}</div>
                            @if ($message->attachment_path)
                                <div class="mt-3">
                                    <span class="text-xs text-slate-500">Attachment:</span>
                                    <a
                                        href="{{ route('portal.tickets.messages.download', [$ticket->id, $message->id]) }}"
                                        class="text-sm font-medium text-slate-900 hover:underline"
                                    >
                                        {{ $message->attachment_name ?: 'download' }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-sm text-slate-600">No messages yet.</div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-sm font-semibold">Reply</div>
                <form method="POST" action="{{ route('portal.tickets.messages.store', $ticket) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                    @csrf

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Message</label>
                        <textarea name="message" rows="4" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">{{ old('message') }}</textarea>
                        @error('message')
                            <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Attachment (optional)</label>
                        <input type="file" name="attachment" class="mt-1 block w-full text-sm text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800" />
                        @error('attachment')
                            <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                        Send Reply
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

