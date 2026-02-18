@extends('layouts.admin')

@section('title', 'Time')
@section('subtitle', 'Track billable and non-billable time')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <form method="GET" class="grid w-full gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm lg:grid-cols-6">
            <div class="lg:col-span-2">
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Project</label>
                <select name="project_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                    <option value="">All projects</option>
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}" @selected((string) request('project_id') === (string) $project->id)>{{ $project->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">User</label>
                <select name="user_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                    <option value="">All users</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected((string) request('user_id') === (string) $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">From</label>
                <input type="date" name="from" value="{{ request('from') }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
            </div>
            <div>
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">To</label>
                <input type="date" name="to" value="{{ request('to') }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
            </div>
            <div class="flex items-end gap-2 lg:col-span-6">
                <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Filter</button>
                <a href="{{ route('admin.time-entries.index') }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
                <div class="flex-1"></div>
                <a href="{{ route('admin.time-entries.create') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">New Entry</a>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Date</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Project</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">User</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Hours</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Billable</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Value</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($timeEntries as $entry)
                        @php
                            $hours = ((int) $entry->duration_minutes) / 60;
                            $valueCents = (int) round(((int) $entry->duration_minutes) * ((int) $entry->hourly_rate_cents) / 60);
                        @endphp
                        <tr>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $entry->work_date?->toFormattedDateString() ?: 'N/A' }}</td>
                            <td class="px-5 py-3">
                                <div class="text-sm font-semibold text-slate-900">
                                    <a href="{{ route('admin.projects.show', $entry->project) }}" class="hover:underline">{{ $entry->project->name }}</a>
                                </div>
                                @if ($entry->task)
                                    <div class="text-xs text-slate-500">{{ $entry->task->title }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $entry->user?->name ?: 'N/A' }}</td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ number_format($hours, 2) }}</td>
                            <td class="px-5 py-3">
                                @if ($entry->billable)
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-900">Yes</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-900">No</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $entry->billable ? \App\Support\Money::formatUsd($valueCents) : '-' }}</td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.time-entries.show', $entry) }}" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                        View
                                    </a>
                                    <a href="{{ route('admin.time-entries.edit', $entry) }}" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.time-entries.destroy', $entry) }}" onsubmit="return confirm('Delete this time entry?');">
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
                            <td class="px-5 py-8 text-sm text-slate-600" colspan="7">No time entries yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $timeEntries->links() }}
    </div>
@endsection

