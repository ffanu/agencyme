@extends('layouts.admin')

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
        $slaDue = $ticket->slaDueAt();
        $slaState = $ticket->slaState();
        $slaBadge = match ($slaState) {
            'overdue' => 'bg-rose-100 text-rose-900',
            'due_soon' => 'bg-amber-100 text-amber-900',
            'ok' => 'bg-emerald-100 text-emerald-900',
            default => 'bg-slate-100 text-slate-900',
        };
        $slaLabel = match ($slaState) {
            'overdue' => 'Overdue',
            'due_soon' => 'Due soon',
            'ok' => 'On track',
            default => 'N/A',
        };
        $messages = $ticket->messages->sortBy('id');
    @endphp

    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div class="text-sm text-slate-600">
            Client:
            <a href="{{ route('admin.clients.show', $ticket->client) }}" class="font-medium text-slate-900 hover:underline">{{ $ticket->client->name }}</a>
            @if ($ticket->project)
                <span class="mx-2 text-slate-300">|</span>
                Project:
                <a href="{{ route('admin.projects.show', $ticket->project) }}" class="font-medium text-slate-900 hover:underline">{{ $ticket->project->name }}</a>
            @endif
        </div>

        <div class="flex items-center gap-2">
            <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}" onsubmit="return confirm('Delete this ticket?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-md border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-800 hover:bg-rose-100">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-1">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-sm font-semibold">Overview</div>
                <div class="mt-3 space-y-2 text-sm text-slate-700">
                    <div>
                        <span class="font-medium text-slate-900">Status:</span>
                        <span class="ml-1 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $statusBadge }}">{{ ucfirst($ticket->status) }}</span>
                    </div>
                    <div><span class="font-medium text-slate-900">Priority:</span> {{ $priorityLabel }}</div>
                    <div><span class="font-medium text-slate-900">Assigned to:</span> {{ $ticket->assignedTo?->name ?: 'Unassigned' }}</div>
                    <div><span class="font-medium text-slate-900">Last reply:</span> {{ $ticket->last_reply_at?->toDayDateTimeString() ?: 'N/A' }}</div>
                    @if ($slaDue)
                        <div>
                            <span class="font-medium text-slate-900">SLA:</span>
                            <span class="ml-1 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $slaBadge }}">{{ $slaLabel }}</span>
                            <div class="mt-1 text-xs text-slate-500">Due: {{ $slaDue->toDayDateTimeString() }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-sm font-semibold">Update Ticket</div>

                <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
                        <select name="status" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                            <option value="open" @selected(old('status', $ticket->status) === 'open')>Open</option>
                            <option value="pending" @selected(old('status', $ticket->status) === 'pending')>Pending</option>
                            <option value="closed" @selected(old('status', $ticket->status) === 'closed')>Closed</option>
                        </select>
                        @error('status')
                            <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Assign to</label>
                        <select name="assigned_to_user_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                            <option value="">Unassigned</option>
                            @foreach ($staffUsers as $staff)
                                <option value="{{ $staff->id }}" @selected((string) old('assigned_to_user_id', $ticket->assigned_to_user_id) === (string) $staff->id)>
                                    {{ $staff->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to_user_id')
                            <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="w-full rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                        Save
                    </button>
                </form>
            </div>

            @include('partials.comments', [
                'commentableType' => 'ticket',
                'commentableId' => $ticket->id,
                'comments' => $ticket->comments,
            ])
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
                                        href="{{ route('admin.tickets.messages.download', [$ticket->id, $message->id]) }}"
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
                <form method="POST" action="{{ route('admin.tickets.messages.store', $ticket) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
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
