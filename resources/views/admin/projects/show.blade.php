@extends('layouts.admin')

@section('title', 'Project')
@section('subtitle', $project->name)

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div>
            <div class="text-xl font-semibold">{{ $project->name }}</div>
            <div class="text-sm text-slate-500">
                Client:
                <a href="{{ route('admin.clients.show', $project->client) }}" class="font-medium text-slate-700 hover:underline">{{ $project->client->name }}</a>
                <span class="mx-2 text-slate-300">|</span>
                Status: {{ ucfirst(str_replace('_', ' ', $project->status)) }}
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('admin.projects.edit', $project) }}"
                class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
            >
                Edit
            </a>
            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?');">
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
            <div class="text-sm font-semibold">Details</div>
            <div class="mt-3 space-y-2 text-sm text-slate-700">
                <div><span class="font-medium text-slate-900">Start:</span> {{ $project->start_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Due:</span> {{ $project->due_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Completed:</span> {{ $project->completed_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Budget:</span> {{ \App\Support\Money::formatUsd((int) $project->budget_cents) }}</div>
            </div>

            <div class="mt-6 text-sm font-semibold">Description</div>
            <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $project->description ?: 'N/A' }}</div>
        </div>

        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Tasks</div>
                    <div class="text-sm text-slate-500">Create and update tasks for this project.</div>
                </div>

                <div class="px-5 py-4">
                    <form method="POST" action="{{ route('admin.projects.tasks.store', $project) }}" class="grid gap-3 sm:grid-cols-2">
                        @csrf
                        <div class="sm:col-span-2">
                            <label class="text-sm font-semibold text-slate-800" for="title">Title</label>
                            <input
                                id="title"
                                name="title"
                                type="text"
                                value="{{ old('title') }}"
                                class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                                required
                            />
                            @error('title')
                                <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-slate-800" for="assigned_to_user_id">Assign To</label>
                            <select
                                id="assigned_to_user_id"
                                name="assigned_to_user_id"
                                class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                            >
                                <option value="">Unassigned</option>
                                @foreach ($staffUsers as $user)
                                    <option value="{{ $user->id }}" @selected((string) old('assigned_to_user_id') === (string) $user->id)>{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('assigned_to_user_id')
                                <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-slate-800" for="priority">Priority</label>
                            <select
                                id="priority"
                                name="priority"
                                class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                                required
                            >
                                @php($priority = (int) old('priority', 2))
                                <option value="1" @selected($priority === 1)>High</option>
                                <option value="2" @selected($priority === 2)>Normal</option>
                                <option value="3" @selected($priority === 3)>Low</option>
                            </select>
                            @error('priority')
                                <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-slate-800" for="due_date">Due Date</label>
                            <input
                                id="due_date"
                                name="due_date"
                                type="date"
                                value="{{ old('due_date') }}"
                                class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                            />
                            @error('due_date')
                                <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="text-sm font-semibold text-slate-800" for="description">Description</label>
                            <textarea
                                id="description"
                                name="description"
                                rows="3"
                                class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                                Add Task
                            </button>
                        </div>
                    </form>
                </div>

                <div class="overflow-x-auto border-t border-slate-200">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Task</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Assignee</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($project->tasks as $task)
                                <tr>
                                    <td class="px-5 py-3">
                                        <div class="text-sm font-semibold text-slate-900">{{ $task->title }}</div>
                                        <div class="text-xs text-slate-500">
                                            Priority: {{ $task->priority === 1 ? 'High' : ($task->priority === 3 ? 'Low' : 'Normal') }}
                                            @if ($task->due_date)
                                                <span class="mx-2 text-slate-300">|</span>
                                                Due: {{ $task->due_date->toFormattedDateString() }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ $task->assignedTo?->name ?: 'Unassigned' }}</td>
                                    <td class="px-5 py-3">
                                        <form method="POST" action="{{ route('admin.projects.tasks.update', [$project, $task]) }}" class="inline-flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select
                                                name="status"
                                                class="rounded-md border-slate-300 text-sm shadow-sm focus:border-slate-900 focus:ring-slate-900"
                                                onchange="this.form.submit()"
                                            >
                                                <option value="todo" @selected($task->status === 'todo')>To do</option>
                                                <option value="in_progress" @selected($task->status === 'in_progress')>In progress</option>
                                                <option value="done" @selected($task->status === 'done')>Done</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="px-5 py-3 text-right">
                                        <form method="POST" action="{{ route('admin.projects.tasks.destroy', [$project, $task]) }}" onsubmit="return confirm('Delete this task?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md border border-rose-300 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-800 hover:bg-rose-100">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-5 py-6 text-sm text-slate-600" colspan="4">No tasks yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Invoices</div>
                    <a href="{{ route('admin.invoices.create') }}" class="text-sm font-semibold text-slate-700 hover:underline">New Invoice</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Invoice</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Issued</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Total</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($project->invoices as $invoice)
                                <tr>
                                    <td class="px-5 py-3 text-sm font-medium">
                                        <a href="{{ route('admin.invoices.show', $invoice) }}" class="hover:underline">{{ $invoice->number }}</a>
                                    </td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ $invoice->issued_date?->toFormattedDateString() ?: 'N/A' }}</td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ \App\Support\Money::formatUsd((int) $invoice->total_cents) }}</td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ ucfirst($invoice->status) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-5 py-6 text-sm text-slate-600" colspan="4">No invoices for this project yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Deliverables</div>
                    <a href="{{ route('admin.deliverables.create') }}" class="text-sm font-semibold text-slate-700 hover:underline">New Deliverable</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Title</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Published</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($project->deliverables as $deliverable)
                                <tr>
                                    <td class="px-5 py-3 text-sm font-medium">
                                        <a href="{{ route('admin.deliverables.show', $deliverable) }}" class="hover:underline">{{ $deliverable->title }}</a>
                                    </td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ ucfirst(str_replace('_', ' ', $deliverable->status)) }}</td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ $deliverable->published_at?->toDayDateTimeString() ?: 'Not published' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-5 py-6 text-sm text-slate-600" colspan="3">No deliverables for this project yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Tickets</div>
                    <a href="{{ route('admin.tickets.create') }}" class="text-sm font-semibold text-slate-700 hover:underline">New Ticket</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Subject</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Last Reply</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($project->tickets as $ticket)
                                <tr>
                                    <td class="px-5 py-3 text-sm font-medium">
                                        <a href="{{ route('admin.tickets.show', $ticket) }}" class="hover:underline">{{ $ticket->subject }}</a>
                                    </td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ ucfirst($ticket->status) }}</td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ $ticket->last_reply_at?->toDayDateTimeString() ?: 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-5 py-6 text-sm text-slate-600" colspan="3">No tickets for this project yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @include('partials.comments', [
                'commentableType' => 'project',
                'commentableId' => $project->id,
                'comments' => $project->comments,
            ])
        </div>
    </div>
@endsection
