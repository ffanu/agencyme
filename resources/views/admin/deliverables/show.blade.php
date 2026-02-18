@extends('layouts.admin')

@section('title', 'Deliverable')
@section('subtitle', $deliverable->title)

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div class="text-sm text-slate-600">
            Project:
            <a href="{{ route('admin.projects.show', $deliverable->project) }}" class="font-medium text-slate-900 hover:underline">{{ $deliverable->project->name }}</a>
            <span class="mx-2 text-slate-300">|</span>
            Client:
            <a href="{{ route('admin.clients.show', $deliverable->project->client) }}" class="font-medium text-slate-900 hover:underline">{{ $deliverable->project->client->name }}</a>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.deliverables.edit', $deliverable) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Edit
            </a>
            <form method="POST" action="{{ route('admin.deliverables.destroy', $deliverable) }}" onsubmit="return confirm('Delete this deliverable?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-md border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-800 hover:bg-rose-100">
                    Delete
                </button>
            </form>
        </div>
    </div>

    @php
        $status = (string) $deliverable->status;
        $badge = match ($status) {
            'approved' => 'bg-emerald-100 text-emerald-900',
            'rejected' => 'bg-rose-100 text-rose-900',
            'waiting_approval' => 'bg-sky-100 text-sky-900',
            default => 'bg-slate-100 text-slate-900',
        };
    @endphp

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-1">
            <div class="text-sm font-semibold">Summary</div>
            <div class="mt-3 space-y-2 text-sm text-slate-700">
                <div>
                    <span class="font-medium text-slate-900">Status:</span>
                    <span class="ml-1 inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $badge }}">
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </span>
                </div>
                <div><span class="font-medium text-slate-900">Due:</span> {{ $deliverable->due_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Published:</span> {{ $deliverable->published_at?->toDayDateTimeString() ?: 'Not published' }}</div>
                <div><span class="font-medium text-slate-900">Created by:</span> {{ $deliverable->createdBy?->name ?: 'N/A' }}</div>
            </div>

            <div class="mt-6 text-sm font-semibold">Description</div>
            <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $deliverable->description ?: 'N/A' }}</div>
        </div>

        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Files</div>
                    <div class="text-sm text-slate-500">Uploaded files are stored privately and served via download endpoints.</div>
                </div>

                <div class="p-5">
                    <form method="POST" action="{{ route('admin.deliverables.files.store', $deliverable) }}" enctype="multipart/form-data" class="mb-4 flex flex-wrap items-center gap-2">
                        @csrf
                        <input type="file" name="file" class="block text-sm text-slate-700 file:mr-3 file:rounded-md file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800" />
                        <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                            Upload
                        </button>
                        @error('file')
                            <div class="w-full text-xs text-rose-700">{{ $message }}</div>
                        @enderror
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">File</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Version</th>
                                    <th class="px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Size</th>
                                    <th class="px-4 py-2 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @forelse ($deliverable->files as $file)
                                    @php
                                        $mime = $file->mime_type;
                                        $previewable = is_string($mime) && (str_starts_with($mime, 'image/') || $mime === 'application/pdf');
                                    @endphp
                                    <tr>
                                        <td class="px-4 py-2 text-sm text-slate-900">{{ $file->original_name }}</td>
                                        <td class="px-4 py-2 text-sm text-slate-700">v{{ (int) ($file->version ?? 1) }}</td>
                                        <td class="px-4 py-2 text-sm text-slate-700">{{ number_format(((int) $file->size_bytes) / 1024, 1) }} KB</td>
                                        <td class="px-4 py-2 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                @if ($previewable)
                                                    <a href="{{ route('admin.deliverables.files.preview', [$deliverable, $file]) }}" target="_blank" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                        Preview
                                                    </a>
                                                @endif
                                                <a href="{{ route('admin.deliverables.files.download', [$deliverable, $file]) }}" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                    Download
                                                </a>
                                                <form method="POST" action="{{ route('admin.deliverables.files.destroy', [$deliverable, $file]) }}" onsubmit="return confirm('Delete this file?');">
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
                                        <td class="px-4 py-6 text-sm text-slate-600" colspan="4">No files uploaded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-sm font-semibold">Approvals</div>
                <div class="mt-3 space-y-3">
                    @forelse ($deliverable->approvals as $approval)
                        @php
                            $b = $approval->status === 'approved' ? 'bg-emerald-100 text-emerald-900' : 'bg-rose-100 text-rose-900';
                        @endphp
                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="text-sm font-semibold text-slate-900">{{ $approval->user?->name ?: 'Client' }}</div>
                                <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $b }}">{{ ucfirst($approval->status) }}</span>
                            </div>
                            <div class="mt-1 text-xs text-slate-500">{{ $approval->decided_at?->toDayDateTimeString() }}</div>
                            @if ($approval->notes)
                                <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $approval->notes }}</div>
                            @endif
                        </div>
                    @empty
                        <div class="text-sm text-slate-600">No approvals yet.</div>
                    @endforelse
                </div>
            </div>

            @include('partials.comments', [
                'commentableType' => 'deliverable',
                'commentableId' => $deliverable->id,
                'comments' => $deliverable->comments,
            ])
        </div>
    </div>
@endsection
