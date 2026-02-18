<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deliverable;
use App\Models\Project;
use App\Support\ActivityLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DeliverableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.deliverables.index', [
            'deliverables' => Deliverable::with(['project.client'])->latest()->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.deliverables.create', [
            'projects' => Project::with('client')->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,waiting_approval'],
            'due_date' => ['nullable', 'date'],
        ]);

        $deliverable = Deliverable::create([
            ...$data,
            'created_by_user_id' => $request->user()->id,
            'published_at' => $data['status'] === 'waiting_approval' ? now() : null,
        ]);

        ActivityLog::add('deliverable.created', $deliverable);

        return redirect()
            ->route('admin.deliverables.show', $deliverable)
            ->with('success', 'Deliverable created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Deliverable $deliverable): View
    {
        $deliverable->load([
            'project.client',
            'files',
            'approvals.user',
            'comments.user',
        ]);

        return view('admin.deliverables.show', [
            'deliverable' => $deliverable,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Deliverable $deliverable): View
    {
        return view('admin.deliverables.edit', [
            'deliverable' => $deliverable,
            'projects' => Project::with('client')->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Deliverable $deliverable): RedirectResponse
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,waiting_approval,approved,rejected'],
            'due_date' => ['nullable', 'date'],
        ]);

        $publishedAt = $deliverable->published_at;
        if ($data['status'] === 'waiting_approval' && $publishedAt === null) {
            $publishedAt = now();
        }
        if ($data['status'] === 'draft') {
            $publishedAt = null;
        }

        $deliverable->update([
            ...$data,
            'published_at' => $publishedAt,
        ]);

        ActivityLog::add('deliverable.updated', $deliverable);

        return redirect()
            ->route('admin.deliverables.show', $deliverable)
            ->with('success', 'Deliverable updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Deliverable $deliverable): RedirectResponse
    {
        $deliverable->load('files');
        foreach ($deliverable->files as $file) {
            Storage::delete($file->path);
        }

        $deliverable->delete();

        ActivityLog::add('deliverable.deleted');

        return redirect()
            ->route('admin.deliverables.index')
            ->with('success', 'Deliverable deleted.');
    }
}
