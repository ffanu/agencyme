@extends('layouts.admin')

@section('title', 'Kanban')
@section('subtitle', 'Task board')

@section('content')
    <form method="GET" class="mb-4 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm lg:grid-cols-6">
        <div class="lg:col-span-2">
            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Project</label>
            <select name="project_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                <option value="">All projects</option>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" @selected((string) request('project_id') === (string) $project->id)>
                        {{ $project->name }} ({{ $project->client->name }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Assignee</label>
            <select name="assigned_to_user_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                <option value="">All staff</option>
                @foreach ($staffUsers as $user)
                    <option value="{{ $user->id }}" @selected((string) request('assigned_to_user_id') === (string) $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
            <select name="status" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                <option value="">All</option>
                <option value="todo" @selected(request('status') === 'todo')>To do</option>
                <option value="in_progress" @selected(request('status') === 'in_progress')>In progress</option>
                <option value="done" @selected(request('status') === 'done')>Done</option>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Filter</button>
            <a href="{{ route('admin.tasks.board') }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
        </div>
    </form>

    @php
        $todo = $tasks->where('status', 'todo');
        $inProgress = $tasks->where('status', 'in_progress');
        $done = $tasks->where('status', 'done');

        $cols = [
            ['key' => 'todo', 'title' => 'To do', 'items' => $todo, 'bg' => 'bg-slate-50'],
            ['key' => 'in_progress', 'title' => 'In progress', 'items' => $inProgress, 'bg' => 'bg-sky-50'],
            ['key' => 'done', 'title' => 'Done', 'items' => $done, 'bg' => 'bg-emerald-50'],
        ];
    @endphp

    <div class="grid gap-4 lg:grid-cols-3">
        @foreach ($cols as $col)
            <div class="rounded-xl border border-slate-200 {{ $col['bg'] }} p-4">
                <div class="mb-3 flex items-center justify-between">
                    <div class="text-sm font-semibold text-slate-900">{{ $col['title'] }}</div>
                    <div class="text-xs font-semibold text-slate-600">{{ $col['items']->count() }}</div>
                </div>

                <div class="space-y-3">
                    @forelse ($col['items'] as $task)
                        @php
                            $priorityLabel = $task->priority === 1 ? 'High' : ($task->priority === 3 ? 'Low' : 'Normal');
                            $due = $task->due_date?->toDateString();
                            $isOverdue = $task->due_date && $task->due_date->isPast() && $task->status !== 'done';
                        @endphp
                        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="text-sm font-semibold text-slate-900">{{ $task->title }}</div>
                                    <div class="mt-1 text-xs text-slate-500">
                                        <a href="{{ route('admin.projects.show', $task->project) }}" class="font-medium text-slate-700 hover:underline">{{ $task->project->name }}</a>
                                        <span class="mx-2 text-slate-300">|</span>
                                        {{ $task->project->client->name }}
                                    </div>
                                </div>
                                <div class="text-xs font-semibold text-slate-600">{{ $priorityLabel }}</div>
                            </div>

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                                <div>
                                    Assignee: <span class="font-medium text-slate-800">{{ $task->assignedTo?->name ?: 'Unassigned' }}</span>
                                </div>
                                <div>
                                    Due:
                                    <span class="font-medium {{ $isOverdue ? 'text-rose-700' : 'text-slate-800' }}">
                                        {{ $due ?: 'N/A' }}
                                    </span>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('admin.tasks.status', $task) }}" class="mt-3">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" onchange="this.form.submit()">
                                    <option value="todo" @selected($task->status === 'todo')>To do</option>
                                    <option value="in_progress" @selected($task->status === 'in_progress')>In progress</option>
                                    <option value="done" @selected($task->status === 'done')>Done</option>
                                </select>
                            </form>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-slate-300 bg-white/60 p-6 text-sm text-slate-600">
                            No tasks.
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
@endsection

