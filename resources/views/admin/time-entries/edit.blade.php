@extends('layouts.admin')

@section('title', 'Edit Time Entry')
@section('subtitle', ($timeEntry->work_date?->toFormattedDateString() ?: 'N/A').' • '.$timeEntry->project->name)

@section('content')
    @php
        $durationHours = number_format(((int) $timeEntry->duration_minutes) / 60, 2, '.', '');
        $hourlyRate = number_format(((int) $timeEntry->hourly_rate_cents) / 100, 2, '.', '');
    @endphp

    <form method="POST" action="{{ route('admin.time-entries.update', $timeEntry) }}" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Project</label>
                    <select name="project_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" @selected((string) old('project_id', $timeEntry->project_id) === (string) $project->id)>
                                {{ $project->name }} ({{ $project->client->name }})
                            </option>
                        @endforeach
                    </select>
                    @error('project_id')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Task (optional)</label>
                    <select name="task_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                        <option value="">No task</option>
                        @foreach ($tasks as $task)
                            <option value="{{ $task->id }}" @selected((string) old('task_id', $timeEntry->task_id) === (string) $task->id)>
                                {{ $task->title }} ({{ $task->project->name }})
                            </option>
                        @endforeach
                    </select>
                    @error('task_id')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">User</label>
                    <select name="user_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected((string) old('user_id', $timeEntry->user_id) === (string) $user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Work Date</label>
                    <input type="date" name="work_date" value="{{ old('work_date', optional($timeEntry->work_date)->toDateString()) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('work_date')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Duration (hours)</label>
                    <input type="number" step="0.01" min="0.01" max="24" name="duration_hours" value="{{ old('duration_hours', $durationHours) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('duration_hours')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hourly Rate (USD)</label>
                    <input type="number" step="0.01" min="0" name="hourly_rate" value="{{ old('hourly_rate', $hourlyRate) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('hourly_rate')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="billable" value="1" class="rounded border-slate-300 text-slate-900 focus:ring-slate-300" @checked(old('billable', (bool) $timeEntry->billable)) />
                        Billable
                    </label>
                </div>

                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description (optional)</label>
                    <textarea name="description" rows="3" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">{{ old('description', $timeEntry->description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.time-entries.show', $timeEntry) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancel
            </a>
            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Save Changes
            </button>
        </div>
    </form>
@endsection

