@extends('layouts.admin')

@section('title', 'Recurring')
@section('subtitle', 'Recurring invoice templates')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <div class="text-sm text-slate-600">{{ $recurringInvoices->total() }} total</div>
        <a href="{{ route('admin.recurring-invoices.create') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
            New Template
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Template</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Client</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Next Run</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($recurringInvoices as $template)
                        @php
                            $badge = $template->status === 'active' ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-900';
                        @endphp
                        <tr>
                            <td class="px-5 py-3">
                                <div class="text-sm font-semibold text-slate-900">
                                    <a href="{{ route('admin.recurring-invoices.show', $template) }}" class="hover:underline">{{ $template->title }}</a>
                                </div>
                                <div class="text-xs text-slate-500">
                                    Every {{ $template->interval_count }} {{ $template->interval_unit }}(s)
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                <div class="text-sm text-slate-900">
                                    <a href="{{ route('admin.clients.show', $template->client) }}" class="font-medium hover:underline">{{ $template->client->name }}</a>
                                </div>
                                @if ($template->project)
                                    <div class="text-xs text-slate-500">{{ $template->project->name }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $badge }}">
                                    {{ ucfirst($template->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $template->next_run_date?->toFormattedDateString() ?: 'N/A' }}</td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.recurring-invoices.show', $template) }}" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                        View
                                    </a>
                                    <a href="{{ route('admin.recurring-invoices.edit', $template) }}" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.recurring-invoices.destroy', $template) }}" onsubmit="return confirm('Delete this recurring invoice template?');">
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
                            <td class="px-5 py-8 text-sm text-slate-600" colspan="5">No templates yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $recurringInvoices->links() }}
    </div>
@endsection

