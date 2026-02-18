<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\TimeEntry;
use App\Models\User;
use App\Support\ActivityLog;
use App\Support\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TimeEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = TimeEntry::query()
            ->with(['project', 'task', 'user'])
            ->orderByDesc('work_date')
            ->orderByDesc('id');

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->string('project_id')->toString());
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->string('user_id')->toString());
        }

        if ($request->filled('from')) {
            $query->whereDate('work_date', '>=', $request->string('from')->toString());
        }

        if ($request->filled('to')) {
            $query->whereDate('work_date', '<=', $request->string('to')->toString());
        }

        return view('admin.time-entries.index', [
            'timeEntries' => $query->paginate(20)->withQueryString(),
            'projects' => Project::orderBy('name')->get(),
            'users' => User::whereIn('role', ['admin', 'staff'])->orderBy('name')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.time-entries.create', [
            'projects' => Project::with('client')->orderBy('name')->get(),
            'tasks' => Task::with('project')->orderBy('title')->get(),
            'users' => User::whereIn('role', ['admin', 'staff'])->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'task_id' => ['nullable', 'exists:tasks,id'],
            'user_id' => ['required', 'exists:users,id'],
            'work_date' => ['required', 'date'],
            'duration_hours' => ['required', 'numeric', 'min:0.01', 'max:24'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0'],
            'billable' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
        ]);

        $durationMinutes = (int) round(((float) $data['duration_hours']) * 60);
        $rate = $data['hourly_rate'] ?? Settings::get('time.default_hourly_rate', '0');
        $rateCents = (int) round(((float) $rate) * 100);

        $entry = TimeEntry::create([
            'project_id' => $data['project_id'],
            'task_id' => $data['task_id'] ?? null,
            'user_id' => $data['user_id'],
            'work_date' => $data['work_date'],
            'duration_minutes' => $durationMinutes,
            'hourly_rate_cents' => $rateCents,
            'billable' => (bool) ($data['billable'] ?? false),
            'description' => $data['description'] ?? null,
        ]);

        ActivityLog::add('time_entry.created', $entry);

        return redirect()
            ->route('admin.time-entries.index')
            ->with('success', 'Time entry created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TimeEntry $time_entry): View
    {
        $time_entry->load(['project.client', 'task', 'user']);

        return view('admin.time-entries.show', [
            'timeEntry' => $time_entry,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TimeEntry $time_entry): View
    {
        return view('admin.time-entries.edit', [
            'timeEntry' => $time_entry,
            'projects' => Project::with('client')->orderBy('name')->get(),
            'tasks' => Task::with('project')->orderBy('title')->get(),
            'users' => User::whereIn('role', ['admin', 'staff'])->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TimeEntry $time_entry): RedirectResponse
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'task_id' => ['nullable', 'exists:tasks,id'],
            'user_id' => ['required', 'exists:users,id'],
            'work_date' => ['required', 'date'],
            'duration_hours' => ['required', 'numeric', 'min:0.01', 'max:24'],
            'hourly_rate' => ['nullable', 'numeric', 'min:0'],
            'billable' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string'],
        ]);

        $durationMinutes = (int) round(((float) $data['duration_hours']) * 60);
        $rate = $data['hourly_rate'] ?? Settings::get('time.default_hourly_rate', '0');
        $rateCents = (int) round(((float) $rate) * 100);

        $time_entry->update([
            'project_id' => $data['project_id'],
            'task_id' => $data['task_id'] ?? null,
            'user_id' => $data['user_id'],
            'work_date' => $data['work_date'],
            'duration_minutes' => $durationMinutes,
            'hourly_rate_cents' => $rateCents,
            'billable' => (bool) ($data['billable'] ?? false),
            'description' => $data['description'] ?? null,
        ]);

        ActivityLog::add('time_entry.updated', $time_entry);

        return redirect()
            ->route('admin.time-entries.show', $time_entry)
            ->with('success', 'Time entry updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TimeEntry $time_entry): RedirectResponse
    {
        $time_entry->delete();

        ActivityLog::add('time_entry.deleted');

        return redirect()
            ->route('admin.time-entries.index')
            ->with('success', 'Time entry deleted.');
    }
}
