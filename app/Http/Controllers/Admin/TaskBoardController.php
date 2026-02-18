<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskBoardController extends Controller
{
    public function index(Request $request): View
    {
        $query = Task::query()
            ->with(['project.client', 'assignedTo'])
            ->latest('due_date')
            ->latest('id');

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->string('project_id')->toString());
        }

        if ($request->filled('assigned_to_user_id')) {
            $query->where('assigned_to_user_id', $request->string('assigned_to_user_id')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $tasks = $query->get();

        return view('admin.tasks.board', [
            'tasks' => $tasks,
            'projects' => Project::with('client')->orderBy('name')->get(),
            'staffUsers' => User::whereIn('role', ['admin', 'staff'])->orderBy('name')->get(),
        ]);
    }

    public function updateStatus(Request $request, Task $task): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:todo,in_progress,done'],
        ]);

        $task->update([
            'status' => $data['status'],
            'completed_at' => $data['status'] === 'done' ? ($task->completed_at ?? now()) : null,
        ]);

        return back()->with('success', 'Task updated.');
    }
}

