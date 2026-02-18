@extends('layouts.admin')

@section('title', 'Edit Project')
@section('subtitle', 'Update project details')

@section('content')
    <div class="max-w-3xl">
        <form method="POST" action="{{ route('admin.projects.update', $project) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="text-sm font-semibold text-slate-800" for="client_id">Client</label>
                        <select
                            id="client_id"
                            name="client_id"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                            required
                        >
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" @selected((string) old('client_id', $project->client_id) === (string) $client->id)>{{ $client->name }}</option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-sm font-semibold text-slate-800" for="name">Project Name</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $project->name) }}"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                            required
                        />
                        @error('name')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-sm font-semibold text-slate-800" for="description">Description</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        >{{ old('description', $project->description) }}</textarea>
                        @error('description')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-800" for="status">Status</label>
                        <select
                            id="status"
                            name="status"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                            required
                        >
                            @php($status = old('status', $project->status))
                            <option value="active" @selected($status === 'active')>Active</option>
                            <option value="on_hold" @selected($status === 'on_hold')>On hold</option>
                            <option value="completed" @selected($status === 'completed')>Completed</option>
                        </select>
                        @error('status')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-800" for="budget">Budget (USD)</label>
                        <input
                            id="budget"
                            name="budget"
                            type="number"
                            step="0.01"
                            min="0"
                            value="{{ old('budget', number_format(((int) $project->budget_cents) / 100, 2, '.', '')) }}"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        />
                        @error('budget')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-800" for="start_date">Start Date</label>
                        <input
                            id="start_date"
                            name="start_date"
                            type="date"
                            value="{{ old('start_date', optional($project->start_date)->toDateString()) }}"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        />
                        @error('start_date')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-800" for="due_date">Due Date</label>
                        <input
                            id="due_date"
                            name="due_date"
                            type="date"
                            value="{{ old('due_date', optional($project->due_date)->toDateString()) }}"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        />
                        @error('due_date')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-sm font-semibold text-slate-800" for="completed_date">Completed Date</label>
                        <input
                            id="completed_date"
                            name="completed_date"
                            type="date"
                            value="{{ old('completed_date', optional($project->completed_date)->toDateString()) }}"
                            class="mt-2 w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900"
                        />
                        @error('completed_date')
                            <div class="mt-2 text-sm text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                    Save Changes
                </button>
                <a href="{{ route('admin.projects.show', $project) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection

