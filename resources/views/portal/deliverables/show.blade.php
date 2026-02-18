@extends('layouts.portal')

@section('title', 'Deliverable')
@section('subtitle', $deliverable->title)

@section('content')
    @php
        $status = (string) $deliverable->status;
        $badge = match ($status) {
            'approved' => 'bg-emerald-100 text-emerald-900',
            'rejected' => 'bg-rose-100 text-rose-900',
            'waiting_approval' => 'bg-sky-100 text-sky-900',
            default => 'bg-slate-100 text-slate-900',
        };
        $latestApproval = $deliverable->approvals->first();
    @endphp

    <div class="mb-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="text-sm text-slate-600">
                Project: <span class="font-medium text-slate-900">{{ $deliverable->project->name }}</span>
            </div>
            <div>
                <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $badge }}">
                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                </span>
            </div>
        </div>
        @if ($deliverable->description)
            <div class="mt-3 whitespace-pre-line text-sm text-slate-700">{{ $deliverable->description }}</div>
        @endif
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-1">
            <div class="text-sm font-semibold">Details</div>
            <div class="mt-3 space-y-2 text-sm text-slate-700">
                <div><span class="font-medium text-slate-900">Due:</span> {{ $deliverable->due_date?->toFormattedDateString() ?: 'N/A' }}</div>
                <div><span class="font-medium text-slate-900">Published:</span> {{ $deliverable->published_at?->toDayDateTimeString() ?: 'N/A' }}</div>
            </div>

            @if ($latestApproval)
                <div class="mt-6 text-sm font-semibold">Latest Decision</div>
                <div class="mt-2 text-sm text-slate-700">
                    <span class="font-medium text-slate-900">{{ ucfirst($latestApproval->status) }}</span>
                    <div class="text-xs text-slate-500">{{ $latestApproval->decided_at?->toDayDateTimeString() }}</div>
                    @if ($latestApproval->notes)
                        <div class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $latestApproval->notes }}</div>
                    @endif
                </div>
            @endif
        </div>

        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <div class="font-semibold">Files</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">File</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Version</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Size</th>
                                <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($deliverable->files as $file)
                                @php
                                    $mime = $file->mime_type;
                                    $previewable = is_string($mime) && (str_starts_with($mime, 'image/') || $mime === 'application/pdf');
                                @endphp
                                <tr>
                                    <td class="px-5 py-3 text-sm text-slate-900">{{ $file->original_name }}</td>
                                    <td class="px-5 py-3 text-sm text-slate-700">v{{ (int) ($file->version ?? 1) }}</td>
                                    <td class="px-5 py-3 text-sm text-slate-700">{{ number_format(((int) $file->size_bytes) / 1024, 1) }} KB</td>
                                    <td class="px-5 py-3 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @if ($previewable)
                                                <a
                                                    href="{{ route('portal.deliverables.files.preview', [$deliverable, $file]) }}"
                                                    target="_blank"
                                                    class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                                                >
                                                    Preview
                                                </a>
                                            @endif
                                            <a href="{{ route('portal.deliverables.files.download', [$deliverable, $file]) }}" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                Download
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-5 py-6 text-sm text-slate-600" colspan="4">No files.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($deliverable->status === 'waiting_approval')
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="text-sm font-semibold">Approval</div>
                    <div class="mt-1 text-sm text-slate-500">Add notes (optional) and choose approve or reject.</div>

                    <form method="POST" action="{{ route('portal.deliverables.approve', $deliverable) }}" class="mt-4 space-y-3">
                        @csrf
                        <textarea name="notes" rows="3" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm" placeholder="Notes (optional)">{{ old('notes') }}</textarea>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="submit" class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                Approve
                            </button>
                            <button
                                type="submit"
                                formaction="{{ route('portal.deliverables.reject', $deliverable) }}"
                                class="rounded-md border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-800 hover:bg-rose-100"
                                onclick="return confirm('Reject this deliverable?');"
                            >
                                Reject
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
