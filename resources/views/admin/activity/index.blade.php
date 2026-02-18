@extends('layouts.admin')

@section('title', 'Activity')
@section('subtitle', 'Audit trail for key actions')

@section('content')
    <form method="GET" class="mb-4 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm lg:grid-cols-4">
        <div>
            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Action</label>
            <input
                type="text"
                name="action"
                value="{{ request('action') }}"
                class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200"
                placeholder="e.g. invoice.created"
            />
        </div>
        <div>
            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">User ID</label>
            <input
                type="number"
                name="user_id"
                value="{{ request('user_id') }}"
                class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200"
                placeholder="e.g. 1"
            />
        </div>
        <div>
            <label class="text-xs font-semibold uppercase tracking-wide text-slate-500">Subject Type</label>
            <input
                type="text"
                name="subject_type"
                value="{{ request('subject_type') }}"
                class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200"
                placeholder="App\\Models\\Invoice"
            />
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Filter
            </button>
            <a href="{{ route('admin.activity.index') }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Reset
            </a>
        </div>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">When</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Action</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">User</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Subject</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Meta</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($activities as $activity)
                        @php
                            $subjectLabel = $activity->subject_type ? class_basename($activity->subject_type) . ' #' . $activity->subject_id : 'N/A';
                            $subjectUrl = null;
                            if ($activity->subject_type === \App\Models\Invoice::class) {
                                $subjectUrl = route('admin.invoices.show', $activity->subject_id);
                            } elseif ($activity->subject_type === \App\Models\Project::class) {
                                $subjectUrl = route('admin.projects.show', $activity->subject_id);
                            } elseif ($activity->subject_type === \App\Models\Proposal::class) {
                                $subjectUrl = route('admin.proposals.show', $activity->subject_id);
                            } elseif ($activity->subject_type === \App\Models\RecurringInvoice::class) {
                                $subjectUrl = route('admin.recurring-invoices.show', $activity->subject_id);
                            } elseif ($activity->subject_type === \App\Models\TimeEntry::class) {
                                $subjectUrl = route('admin.time-entries.show', $activity->subject_id);
                            } elseif ($activity->subject_type === \App\Models\Expense::class) {
                                $subjectUrl = route('admin.expenses.show', $activity->subject_id);
                            } elseif ($activity->subject_type === \App\Models\Deliverable::class) {
                                $subjectUrl = route('admin.deliverables.show', $activity->subject_id);
                            } elseif ($activity->subject_type === \App\Models\Ticket::class) {
                                $subjectUrl = route('admin.tickets.show', $activity->subject_id);
                            }
                        @endphp
                        <tr>
                            <td class="px-5 py-3 text-sm text-slate-700">
                                {{ $activity->created_at?->toDayDateTimeString() ?: 'N/A' }}
                            </td>
                            <td class="px-5 py-3 text-sm font-semibold text-slate-900">{{ $activity->action }}</td>
                            <td class="px-5 py-3 text-sm text-slate-700">
                                {{ $activity->user?->name ?: 'System' }}
                                @if ($activity->user?->email)
                                    <div class="text-xs text-slate-500">{{ $activity->user->email }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-sm text-slate-700">
                                @if ($subjectUrl)
                                    <a href="{{ $subjectUrl }}" class="font-medium text-slate-900 hover:underline">{{ $subjectLabel }}</a>
                                @else
                                    {{ $subjectLabel }}
                                @endif
                            </td>
                            <td class="px-5 py-3 text-xs text-slate-500">
                                @if ($activity->meta)
                                    <pre class="whitespace-pre-wrap">{{ json_encode($activity->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-5 py-8 text-sm text-slate-600" colspan="5">No activity yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $activities->links() }}
    </div>
@endsection

