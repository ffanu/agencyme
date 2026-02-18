@extends('layouts.admin')

@section('title', 'Edit Deliverable')
@section('subtitle', $deliverable->title)

@section('content')
    <form method="POST" action="{{ route('admin.deliverables.update', $deliverable) }}" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Project</label>
                    <select name="project_id" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" @selected((string) old('project_id', $deliverable->project_id) === (string) $project->id)>
                                {{ $project->name }} ({{ $project->client->name }})
                            </option>
                        @endforeach
                    </select>
                    @error('project_id')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Title</label>
                    <input type="text" name="title" value="{{ old('title', $deliverable->title) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                    @error('title')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description (optional)</label>
                    <textarea name="description" rows="4" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">{{ old('description', $deliverable->description) }}</textarea>
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
                    <select name="status" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm">
                        @foreach (['draft' => 'Draft', 'waiting_approval' => 'Waiting Approval', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $deliverable->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="mt-1 text-xs text-rose-700">{{ $message }}</div>
                    @enderror
                    <div class="mt-1 text-xs text-slate-500">Setting status to "Waiting Approval" publishes to the client portal.</div>
                </div>

                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Due Date (optional)</label>
                    <input type="date" name="due_date" value="{{ old('due_date', optional($deliverable->due_date)->toDateString()) }}" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" />
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.deliverables.show', $deliverable) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancel
            </a>
            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Save Changes
            </button>
        </div>
    </form>
@endsection

