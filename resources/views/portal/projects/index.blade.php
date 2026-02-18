@extends('layouts.portal')

@section('title', 'Projects')
@section('subtitle', 'All your projects')

@section('content')
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Project</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Due</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Budget</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($projects as $project)
                        <tr>
                            <td class="px-5 py-3 text-sm font-semibold">
                                <a href="{{ route('portal.projects.show', $project->id) }}" class="hover:underline">{{ $project->name }}</a>
                                <div class="text-xs font-normal text-slate-500">#{{ $project->id }}</div>
                            </td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $project->due_date?->toFormattedDateString() ?: 'N/A' }}</td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ \App\Support\Money::formatUsd((int) $project->budget_cents) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-5 py-8 text-sm text-slate-600" colspan="4">No projects yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $projects->links() }}
    </div>
@endsection

