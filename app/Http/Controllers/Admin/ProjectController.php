<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::with('client')->latest()->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.projects.create', [
            'clients' => Client::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,on_hold,completed'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'completed_date' => ['nullable', 'date'],
            'budget' => ['nullable', 'numeric', 'min:0'],
        ]);

        $budget = $data['budget'] ?? null;
        unset($data['budget']);
        $data['budget_cents'] = $budget === null ? 0 : (int) round(((float) $budget) * 100);

        $project = Project::create($data);

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Project created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project): View
    {
        $project->load([
            'client',
            'tasks' => fn ($q) => $q->latest(),
            'tasks.assignedTo',
            'invoices' => fn ($q) => $q->latest(),
            'deliverables' => fn ($q) => $q->latest(),
            'tickets' => fn ($q) => $q->latest('last_reply_at')->latest(),
            'comments.user',
        ]);

        return view('admin.projects.show', [
            'project' => $project,
            'staffUsers' => User::whereIn('role', ['admin', 'staff'])->orderBy('name')->get(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project): View
    {
        return view('admin.projects.edit', [
            'project' => $project,
            'clients' => Client::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,on_hold,completed'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'completed_date' => ['nullable', 'date'],
            'budget' => ['nullable', 'numeric', 'min:0'],
        ]);

        $budget = $data['budget'] ?? null;
        unset($data['budget']);
        $data['budget_cents'] = $budget === null ? 0 : (int) round(((float) $budget) * 100);

        $project->update($data);

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Project updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted.');
    }
}
