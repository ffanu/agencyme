@extends('layouts.admin')

@section('title', 'Deliverables')
@section('subtitle', 'Files and approvals for client delivery')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <div class="text-sm text-slate-600">{{ $deliverables->total() }} total</div>
        <a href="{{ route('admin.deliverables.create') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
            New Deliverable
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Title</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Project</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Due</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($deliverables as $deliverable)
                        @php
                            $status = (string) $deliverable->status;
                            $badge = match ($status) {
                                'approved' => 'bg-emerald-100 text-emerald-900',
                                'rejected' => 'bg-rose-100 text-rose-900',
                                'waiting_approval' => 'bg-sky-100 text-sky-900',
                                default => 'bg-slate-100 text-slate-900',
                            };
                        @endphp
                        <tr>
                            <td class="px-5 py-3">
                                <div class="text-sm font-semibold text-slate-900">
                                    <a href="{{ route('admin.deliverables.show', $deliverable) }}" class="hover:underline">{{ $deliverable->title }}</a>
                                </div>
                                <div class="text-xs text-slate-500">#{{ $deliverable->id }}</div>
                            </td>
                            <td class="px-5 py-3">
                                <div class="text-sm text-slate-900">
                                    <a href="{{ route('admin.projects.show', $deliverable->project) }}" class="font-medium hover:underline">{{ $deliverable->project->name }}</a>
                                </div>
                                <div class="text-xs text-slate-500">{{ $deliverable->project->client->name }}</div>
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $badge }}">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $deliverable->due_date?->toFormattedDateString() ?: 'N/A' }}</td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.deliverables.show', $deliverable) }}" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">View</a>
                                    <a href="{{ route('admin.deliverables.edit', $deliverable) }}" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Edit</a>
                                    <form method="POST" action="{{ route('admin.deliverables.destroy', $deliverable) }}" onsubmit="return confirm('Delete this deliverable?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-rose-300 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-800 hover:bg-rose-100">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-5 py-8 text-sm text-slate-600" colspan="5">No deliverables yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $deliverables->links() }}
    </div>
@endsection

