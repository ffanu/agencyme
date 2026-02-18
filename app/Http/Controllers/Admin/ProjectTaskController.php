<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectTaskController extends Controller
{
    public function store(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assigned_to_user_id' => ['nullable', 'exists:users,id'],
            'priority' => ['required', 'integer', 'min:1', 'max:3'],
            'due_date' => ['nullable', 'date'],
        ]);

        $project->tasks()->create([
            ...$data,
            'status' => 'todo',
            'created_by_user_id' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Task created.');
    }

    public function update(Request $request, Project $project, Task $task): RedirectResponse
    {
        if ($task->project_id !== $project->id) {
            abort(404);
        }

        $data = $request->validate([
            'status' => ['required', 'in:todo,in_progress,done'],
        ]);

        $task->update([
            ...$data,
            'completed_at' => $data['status'] === 'done' ? now() : null,
        ]);

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Task updated.');
    }

    public function destroy(Project $project, Task $task): RedirectResponse
    {
        if ($task->project_id !== $project->id) {
            abort(404);
        }

        $task->delete();

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Task deleted.');
    }
}
