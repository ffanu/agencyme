@extends('layouts.portal')

@section('title', 'Project')
@section('subtitle', $project->name)

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-1">
            <div class="text-sm font-semibold">Details</div>
            <div class="mt-3 space-y-2 text-sm text-slate-700">
                <div><span class="font-medium text-slate-900">Status:</span> {{ ucfirst(str_replace('_', ' ', $project->status)) }}</div>
                <div><span class="font-medium text-slate-900">Start:</span> {{ $project->start_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Due:</span> {{ $project->due_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Budget:</span> {{ \App\Support\Money::formatUsd((int) $project->budget_cents) }}</div>
            </div>

            <div class="mt-6 text-sm font-semibold">Description</div>
            <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $project->description ?: 'N/A' }}</div>
        </div>

        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Tasks</div>
                    <div class="text-sm text-slate-500">Task status is managed by the agency team.</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Task</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Due</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($project->tasks as $task)
                                <tr>
                                    <td class="px-5 py-3">
                                        <div class="text-sm font-semibold text-slate-900">{{ $task->title }}</div>
                                        @if ($task->description)
                                            <div class="mt-1 text-xs text-slate-500">{{ $task->description }}</div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ $task->due_date?->toFormattedDateString() ?: 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-5 py-6 text-sm text-slate-600" colspan="3">No tasks yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if (request()->user()->portalCan('deliverables'))
                <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <div class="font-semibold">Deliverables</div>
                        <div class="text-sm text-slate-500">Files published for your approval.</div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Title</th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @forelse ($project->deliverables as $deliverable)
                                    <tr>
                                        <td class="px-5 py-3 text-sm font-semibold text-slate-900">{{ $deliverable->title }}</td>
                                        <td class="px-5 py-3 text-sm text-slate-700">{{ ucfirst(str_replace('_', ' ', $deliverable->status)) }}</td>
                                        <td class="px-5 py-3 text-right">
                                            <a href="{{ route('portal.deliverables.show', $deliverable) }}" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="px-5 py-6 text-sm text-slate-600" colspan="3">No deliverables published yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
